<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SalesReturn;
use App\Models\SalesReturnItem;
use App\Models\ShipmentItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SalesReturnItemController extends Controller
{
    public function options(): JsonResponse
    {
        return response()->json([
            'sales_returns' => SalesReturn::query()
                ->with([
                    'shipment.items.productVariant.product',
                ])
                ->latest()
                ->get(),
        ]);
    }

    public function index(): JsonResponse
    {
        return response()->json(
            SalesReturnItem::query()
                ->with([
                    'salesReturn.shipment',
                    'shipmentItem.productVariant.product',
                ])
                ->latest()
                ->paginate(15)
        );
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validatedData($request);

        $item = DB::transaction(function () use ($data): SalesReturnItem {
            $this->validateAvailableQuantity($data);

            return SalesReturnItem::query()->create($data)->load($this->itemRelations());
        }, 3);

        return response()->json($item, 201);
    }

    public function show(SalesReturnItem $salesReturnItem): JsonResponse
    {
        return response()->json($salesReturnItem->load($this->itemRelations()));
    }

    public function update(Request $request, SalesReturnItem $salesReturnItem): JsonResponse
    {
        $data = $this->validatedData($request, $salesReturnItem);

        $updatedItem = DB::transaction(function () use ($data, $salesReturnItem): SalesReturnItem {
            $this->validateAvailableQuantity($data, $salesReturnItem);
            $salesReturnItem->update($data);

            return $salesReturnItem->load($this->itemRelations());
        }, 3);

        return response()->json($updatedItem);
    }

    public function destroy(SalesReturnItem $salesReturnItem): Response
    {
        $salesReturnItem->delete();

        return response()->noContent();
    }

    /**
     * @return array{sales_return_id: int, shipment_item_id: int, quantity: int}
     */
    private function validatedData(Request $request, ?SalesReturnItem $salesReturnItem = null): array
    {
        $uniqueShipmentItem = Rule::unique('sales_return_items', 'shipment_item_id')
            ->where('sales_return_id', $request->input('sales_return_id'));

        if ($salesReturnItem !== null) {
            $uniqueShipmentItem->ignore($salesReturnItem);
        }

        return $request->validate([
            'sales_return_id' => ['required', 'integer', 'exists:sales_returns,id'],
            'shipment_item_id' => ['required', 'integer', 'exists:shipment_items,id', $uniqueShipmentItem],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);
    }

    /**
     * @param  array{sales_return_id: int, shipment_item_id: int, quantity: int}  $data
     */
    private function validateAvailableQuantity(array $data, ?SalesReturnItem $currentItem = null): void
    {
        $salesReturn = SalesReturn::query()->lockForUpdate()->findOrFail($data['sales_return_id']);
        $shipmentItem = ShipmentItem::query()
            ->where('shipment_id', $salesReturn->shipment_id)
            ->lockForUpdate()
            ->find($data['shipment_item_id']);

        if ($shipmentItem === null) {
            throw ValidationException::withMessages([
                'shipment_item_id' => 'The selected product is not part of this return shipment.',
            ]);
        }

        $alreadyReturned = SalesReturnItem::query()
            ->where('shipment_item_id', $shipmentItem->id)
            ->whereHas('salesReturn', fn ($query) => $query->whereIn('status', ['pending', 'inspected', 'posted']))
            ->when($currentItem !== null, fn ($query) => $query->whereKeyNot($currentItem->id))
            ->sum('quantity');

        if ($alreadyReturned + $data['quantity'] > $shipmentItem->shipped_qty) {
            $availableQuantity = max(0, $shipmentItem->shipped_qty - $alreadyReturned);
            throw ValidationException::withMessages([
                'quantity' => "Only {$availableQuantity} item(s) can be returned for this shipment product.",
            ]);
        }
    }

    /**
     * @return array<int, string>
     */
    private function itemRelations(): array
    {
        return [
            'salesReturn.shipment',
            'shipmentItem.productVariant.product',
        ];
    }
}
