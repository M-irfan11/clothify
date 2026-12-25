<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SalesReturn;
use App\Models\SalesReturnItem;
use App\Models\Shipment;
use App\Models\ShipmentItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SalesReturnController extends Controller
{
    public function options(): JsonResponse
    {
        $shipments = Shipment::query()
            ->whereIn('status', ['dispatched', 'in_transit', 'delivered'])
            ->whereHas('salesOrder.warehouse', fn ($query) => $query->where('status', 'active'))
            ->with([
                'salesOrder.customer:id,customer_name',
                'salesOrder.warehouse:id,warehouse_name',
                'items.productVariant.product:id,product_name',
            ])
            ->orderByDesc('id')
            ->get(['id', 'shipment_no', 'sales_order_id', 'status']);

        $shipmentItemIds = $shipments->flatMap(
            fn (Shipment $shipment) => $shipment->items->pluck('id')
        );
        $returnedQuantities = SalesReturnItem::query()
            ->selectRaw('shipment_item_id, SUM(quantity) as returned_quantity')
            ->whereIn('shipment_item_id', $shipmentItemIds)
            ->whereHas('salesReturn', fn ($query) => $query->whereIn('status', ['pending', 'inspected', 'posted']))
            ->groupBy('shipment_item_id')
            ->pluck('returned_quantity', 'shipment_item_id');

        $shipments = $shipments->map(function (Shipment $shipment) use ($returnedQuantities): Shipment {
            $availableItems = $shipment->items
                ->map(function (ShipmentItem $shipmentItem) use ($returnedQuantities): ShipmentItem {
                    $returnedQuantity = (int) ($returnedQuantities[$shipmentItem->id] ?? 0);
                    $shipmentItem->setAttribute('returned_quantity', $returnedQuantity);
                    $shipmentItem->setAttribute(
                        'available_quantity',
                        max(0, $shipmentItem->shipped_qty - $returnedQuantity)
                    );

                    return $shipmentItem;
                })
                ->filter(fn (ShipmentItem $shipmentItem) => $shipmentItem->available_quantity > 0)
                ->values();

            $shipment->setRelation('items', $availableItems);

            return $shipment;
        })
            ->filter(fn (Shipment $shipment) => $shipment->items->isNotEmpty())
            ->values();

        return response()->json(['shipments' => $shipments]);
    }

    public function index(): JsonResponse
    {
        return response()->json(
            SalesReturn::with([
                'shipment.salesOrder.customer',
                'warehouse',
                'creator',
                'items.shipmentItem.productVariant.product',
            ])
                ->latest()
                ->paginate(15)
        );
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate(array_merge($this->rules(), [
            'items' => ['required', 'array', 'min:1'],
            'items.*.shipment_item_id' => ['required', 'integer', 'distinct', 'exists:shipment_items,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]));

        $salesReturn = DB::transaction(function () use ($request, $data): SalesReturn {
            $shipment = Shipment::query()
                ->whereIn('status', ['dispatched', 'in_transit', 'delivered'])
                ->with('salesOrder.warehouse')
                ->lockForUpdate()
                ->findOrFail($data['shipment_id']);

            $requestedItems = collect($data['items']);
            $shipmentItems = ShipmentItem::query()
                ->where('shipment_id', $shipment->id)
                ->whereIn('id', $requestedItems->pluck('shipment_item_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $returnedQuantities = SalesReturnItem::query()
                ->selectRaw('shipment_item_id, SUM(quantity) as returned_quantity')
                ->whereIn('shipment_item_id', $shipmentItems->keys())
                ->whereHas('salesReturn', fn ($query) => $query->whereIn('status', ['pending', 'inspected', 'posted']))
                ->groupBy('shipment_item_id')
                ->pluck('returned_quantity', 'shipment_item_id');

            foreach ($data['items'] as $index => $item) {
                $shipmentItem = $shipmentItems->get($item['shipment_item_id']);
                if (! $shipmentItem) {
                    throw ValidationException::withMessages([
                        "items.{$index}.shipment_item_id" => 'The selected product is not part of this shipment.',
                    ]);
                }

                $alreadyReturned = (int) ($returnedQuantities[$shipmentItem->id] ?? 0);
                $availableQuantity = $shipmentItem->shipped_qty - $alreadyReturned;
                if ($item['quantity'] > $availableQuantity) {
                    throw ValidationException::withMessages([
                        "items.{$index}.quantity" => "Only {$availableQuantity} units remain available to return.",
                    ]);
                }
            }

            $salesReturn = SalesReturn::query()->create([
                'shipment_id' => $shipment->id,
                'return_date' => $data['return_date'],
                'reason' => $data['reason'],
                'return_no' => 'SR-'.now()->format('ymdHis').'-'.Str::upper(Str::random(4)),
                'warehouse_id' => $shipment->salesOrder->warehouse_id,
                'status' => 'pending',
                'created_by' => $request->user()?->getAuthIdentifier() ?? (app()->isLocal() ? 1 : abort(401)),
            ]);

            foreach ($data['items'] as $item) {
                $salesReturn->items()->create($item);
            }

            return $salesReturn->load([
                'shipment.salesOrder.customer',
                'warehouse',
                'items.shipmentItem.productVariant.product',
            ]);
        });

        return response()->json($salesReturn, 201);
    }

    public function show(SalesReturn $salesReturn): JsonResponse
    {
        return response()->json($salesReturn->load(['shipment.salesOrder.customer', 'warehouse', 'creator']));
    }

    public function update(Request $request, SalesReturn $salesReturn): JsonResponse
    {
        // কোন status থেকে কোন status-এ যাওয়া যাবে
        $next = [
            'pending' => ['pending', 'inspected', 'rejected'],
            'inspected' => ['inspected', 'posted', 'rejected'],
        ];

        if (! isset($next[$salesReturn->status])) {
            return response()->json(['message' => 'এই return আর পরিবর্তন করা যাবে না।'], 422);
        }

        $data = $request->validate($this->rules() + [
            'warehouse_id' => ['required', 'integer', 'exists:warehouses,id'],
            'status' => ['required', Rule::in($next[$salesReturn->status])],
            'credit_amount' => ['sometimes', 'numeric', 'min:0'],
        ]);

        if ((int) $data['shipment_id'] !== (int) $salesReturn->shipment_id) {
            throw ValidationException::withMessages([
                'shipment_id' => 'The shipment cannot be changed after return products are selected.',
            ]);
        }

        $salesReturn->update($data);

        return response()->json($salesReturn);
    }

    public function destroy(SalesReturn $salesReturn): JsonResponse
    {
        if ($salesReturn->status !== 'pending') {
            return response()->json(['message' => 'শুধু pending return মোছা যাবে।'], 422);
        }

        $salesReturn->delete();

        return response()->json(['message' => 'Return মোছা হয়েছে।']);
    }

    private function rules(): array
    {
        return [
            'shipment_id' => [
                'required',
                'integer',
                Rule::exists('shipments', 'id')->whereIn('status', ['dispatched', 'in_transit', 'delivered']),
            ],
            'return_date' => ['required', 'date'],
            'reason' => ['required', 'string', 'max:255'],
        ];
    }
}
