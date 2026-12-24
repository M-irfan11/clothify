<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PackingCarton;
use App\Models\PackingCartonItem;
use App\Models\SaleOrderItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PackingCartonItemController extends Controller
{
    public function options(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'packing_carton_id' => ['nullable', 'integer', 'exists:packing_cartons,id'],
        ]);
        $packingCarton = isset($validated['packing_carton_id'])
            ? PackingCarton::query()->findOrFail($validated['packing_carton_id'])
            : null;

        $salesOrderItems = [];

        if ($packingCarton !== null) {
            $salesOrderItems = SaleOrderItem::query()
                ->where('sales_order_id', $packingCarton->sales_order_id)
                ->with([
                    'productVariant:id,product_id,sku,size,color',
                    'productVariant.product:id,product_name',
                ])
                ->select([
                    'id',
                    'sales_order_id',
                    'product_variant_id',
                    'quantity',
                ])
                ->selectSub(
                    PackingCartonItem::query()
                        ->selectRaw('COALESCE(SUM(quantity), 0)')
                        ->whereColumn('sales_order_item_id', 'sale_order_items.id'),
                    'packed_quantity',
                )
                ->selectSub(
                    PackingCartonItem::query()
                        ->selectRaw('COALESCE(SUM(quantity), 0)')
                        ->where('packing_carton_id', $packingCarton->id)
                        ->whereColumn('sales_order_item_id', 'sale_order_items.id'),
                    'carton_packed_quantity',
                )
                ->orderBy('id')
                ->get();
        }

        return response()->json([
            'packing_cartons' => PackingCarton::query()
                ->with('salesOrder:id,order_no')
                ->orderByDesc('id')
                ->get(['id', 'carton_no', 'sales_order_id']),
            'sales_order_items' => $salesOrderItems,
        ]);
    }

    public function index(): JsonResponse
    {
        $items = PackingCartonItem::query()
            ->with([
                'packingCarton.salesOrder',
                'salesOrderItem.productVariant.product',
            ])
            ->orderByDesc('id')
            ->paginate(15);

        return response()->json($items);
    }

    public function store(Request $request): JsonResponse
    {
        $packingCarton = $this->validatedCarton($request);
        $data = $this->validatedData($request, $packingCarton);

        $item = DB::transaction(function () use ($data): PackingCartonItem {
            $salesOrderItem = SaleOrderItem::query()
                ->lockForUpdate()
                ->findOrFail($data['sales_order_item_id']);

            $this->validateRemainingQuantity($salesOrderItem, $data['quantity']);

            return PackingCartonItem::query()
                ->create($data)
                ->load($this->itemRelations());
        }, 3);

        return response()->json($item, 201);
    }

    public function show(PackingCartonItem $packingCartonItem): JsonResponse
    {
        return response()->json($packingCartonItem->load($this->itemRelations()));
    }

    public function update(Request $request, PackingCartonItem $packingCartonItem): JsonResponse
    {
        $packingCarton = $this->validatedCarton($request);
        $data = $this->validatedData($request, $packingCarton, $packingCartonItem);

        $updatedItem = DB::transaction(function () use ($data, $packingCartonItem): PackingCartonItem {
            $salesOrderItem = SaleOrderItem::query()
                ->lockForUpdate()
                ->findOrFail($data['sales_order_item_id']);

            $this->validateRemainingQuantity($salesOrderItem, $data['quantity'], $packingCartonItem);
            $packingCartonItem->update($data);

            return $packingCartonItem->load($this->itemRelations());
        }, 3);

        return response()->json($updatedItem);
    }

    public function destroy(PackingCartonItem $packingCartonItem): Response
    {
        $packingCartonItem->delete();

        return response()->noContent();
    }

    private function validatedCarton(Request $request): PackingCarton
    {
        $validated = $request->validate([
            'packing_carton_id' => ['required', 'integer', 'exists:packing_cartons,id'],
        ]);

        return PackingCarton::query()->findOrFail($validated['packing_carton_id']);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(
        Request $request,
        PackingCarton $packingCarton,
        ?PackingCartonItem $packingCartonItem = null,
    ): array {
        $orderItemRule = Rule::unique('packing_carton_items', 'sales_order_item_id')
            ->where('packing_carton_id', $packingCarton->id);

        if ($packingCartonItem !== null) {
            $orderItemRule->ignore($packingCartonItem);
        }

        return $request->validate([
            'packing_carton_id' => ['required', 'integer', 'exists:packing_cartons,id'],
            'sales_order_item_id' => [
                'required',
                'integer',
                Rule::exists('sale_order_items', 'id')
                    ->where('sales_order_id', $packingCarton->sales_order_id),
                $orderItemRule,
            ],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);
    }

    private function validateRemainingQuantity(
        SaleOrderItem $salesOrderItem,
        int $requestedQuantity,
        ?PackingCartonItem $currentItem = null,
    ): void {
        $allocatedItems = PackingCartonItem::query()
            ->where('sales_order_item_id', $salesOrderItem->id);

        if ($currentItem !== null) {
            $allocatedItems->where('id', '!=', $currentItem->id);
        }

        if ($allocatedItems->sum('quantity') + $requestedQuantity > $salesOrderItem->quantity) {
            throw ValidationException::withMessages([
                'quantity' => 'The packed quantity cannot exceed the remaining sales order item quantity.',
            ]);
        }
    }

    /**
     * @return array<int, string>
     */
    private function itemRelations(): array
    {
        return [
            'packingCarton.salesOrder',
            'salesOrderItem.productVariant.product',
        ];
    }
}
