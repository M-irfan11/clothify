<?php

namespace App\Http\Controllers;

use App\Models\SaleOrderItem;
use App\Models\Shipment;
use App\Models\ShipmentItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ShipmentItemController extends Controller
{
    public function all(): View
    {
        $items = ShipmentItem::with(['shipment', 'salesOrderItem.salesOrder', 'productVariant'])
            ->latest()
            ->paginate(15);

        return view('shipment_item.index', ['shipment' => null, 'items' => $items]);
    }

    public function selectShipment(Request $request): View|RedirectResponse
    {
        if ($request->filled('shipment_id')) {
            $shipment = Shipment::findOrFail($request->integer('shipment_id'));

            return redirect()->route('shipments.items.create', [
                'shipment' => $shipment->getRouteKey(),
            ]);
        }

        $shipments = Shipment::with('salesOrder')->latest()->get();

        return view('shipment_item.select', compact('shipments'));
    }

    /**
     * Shipment-এর সব item
     */
    public function index(Shipment $shipment)
    {
        $items = $shipment->items()
            ->with(['salesOrderItem.salesOrder', 'productVariant'])
            ->latest()
            ->paginate(15);

        return view('shipment_item.index', compact('shipment', 'items'));
    }

    public function create(Shipment $shipment)
    {
        $shipment->load('salesOrder');
        $salesOrderItems = $shipment->salesOrder
            ->items()
            ->with('productVariant')
            ->get();

        return view('shipment_item.create', compact('shipment', 'salesOrderItems'));
    }

    public function store(Request $request, Shipment $shipment)
    {
        $data = $request->validate([
            'sales_order_item_id' => [
                'required',
                Rule::exists('sale_order_items', 'id')->where('sales_order_id', $shipment->sales_order_id),
                // একই shipment-এ একই sales_order_item দুইবার নয়
                Rule::unique('shipment_items')->where('shipment_id', $shipment->id),
            ],
            'shipped_qty' => ['required', 'integer', 'min:1'],
        ]);

        $salesOrderItem = SaleOrderItem::query()
            ->whereKey($data['sales_order_item_id'])
            ->where('sales_order_id', $shipment->sales_order_id)
            ->firstOrFail();

        $data['shipment_id'] = $shipment->id;
        $data['product_variant_id'] = $salesOrderItem->product_variant_id;

        DB::transaction(function () use ($data) {
            ShipmentItem::create($data);
        });

        return redirect()
            ->route('shipments.items.index', $shipment)
            ->with('success', 'Shipment item added successfully.');
    }

    public function show(Shipment $shipment, ShipmentItem $item)
    {
        $item->load(['salesOrderItem', 'productVariant']);

        return view('shipment_item.show', compact('shipment', 'item'));
    }

    public function edit(Shipment $shipment, ShipmentItem $item)
    {
        $shipment->load('salesOrder');
        $salesOrderItems = $shipment->salesOrder
            ->items()
            ->with('productVariant')
            ->get();

        return view('shipment_item.edit', compact('shipment', 'item', 'salesOrderItems'));
    }

    public function update(Request $request, Shipment $shipment, ShipmentItem $item)
    {
        $data = $request->validate([
            'sales_order_item_id' => [
                'required',
                Rule::exists('sale_order_items', 'id')->where('sales_order_id', $shipment->sales_order_id),
                Rule::unique('shipment_items')
                    ->where('shipment_id', $shipment->id)
                    ->ignore($item->id),
            ],
            'shipped_qty' => ['required', 'integer', 'min:1'],
        ]);

        $salesOrderItem = SaleOrderItem::query()
            ->whereKey($data['sales_order_item_id'])
            ->where('sales_order_id', $shipment->sales_order_id)
            ->firstOrFail();

        $data['product_variant_id'] = $salesOrderItem->product_variant_id;
        $item->update($data);

        return redirect()
            ->route('shipments.items.index', $shipment)
            ->with('success', 'Shipment item updated successfully.');
    }

    public function destroy(Shipment $shipment, ShipmentItem $item)
    {
        $item->delete();

        return redirect()
            ->route('shipments.items.index', $shipment)
            ->with('success', 'Shipment item deleted successfully.');
    }
}
