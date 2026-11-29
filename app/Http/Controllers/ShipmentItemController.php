<?php

namespace App\Http\Controllers;

use App\Models\SalesOrderItem;
use App\Models\Shipment;
use App\Models\ShipmentItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ShipmentItemController extends Controller
{
    public function all(): View
    {
        $items = ShipmentItem::with(['shipment', 'salesOrderItem', 'productVariant'])
            ->latest()
            ->paginate(15);

        return view('shipment_item.index', ['shipment' => null, 'items' => $items]);
    }

    /**
     * Shipment-এর সব item
     */
    public function index(Shipment $shipment)
    {
        $items = $shipment->items()
            ->with(['salesOrderItem', 'productVariant'])
            ->latest()
            ->paginate(15);

        return view('shipment_item.index', compact('shipment', 'items'));
    }

    public function create(Shipment $shipment)
    {
        $salesOrderItems = SalesOrderItem::with('productVariant')->get();

        return view('shipment_item.create', compact('shipment', 'salesOrderItems'));
    }

    public function store(Request $request, Shipment $shipment)
    {
        $data = $request->validate([
            'sales_order_item_id' => [
                'required',
                'exists:sales_order_items,id',
                // একই shipment-এ একই sales_order_item দুইবার নয়
                Rule::unique('shipment_items')->where('shipment_id', $shipment->id),
            ],
            'product_variant_id' => ['required', 'exists:product_variants,id'],
            'shipped_qty' => ['required', 'integer', 'min:1'],
        ]);

        $data['shipment_id'] = $shipment->id;

        DB::transaction(function () use ($data) {
            ShipmentItem::create($data);
        });

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', 'Shipment item added successfully.');
    }

    public function show(Shipment $shipment, ShipmentItem $item)
    {
        $item->load(['salesOrderItem', 'productVariant']);

        return view('shipment_item.show', compact('shipment', 'item'));
    }

    public function edit(Shipment $shipment, ShipmentItem $item)
    {
        $salesOrderItems = SalesOrderItem::with('productVariant')->get();

        return view('shipment_item.edit', compact('shipment', 'item', 'salesOrderItems'));
    }

    public function update(Request $request, Shipment $shipment, ShipmentItem $item)
    {
        $data = $request->validate([
            'sales_order_item_id' => [
                'required',
                'exists:sales_order_items,id',
                Rule::unique('shipment_items')
                    ->where('shipment_id', $shipment->id)
                    ->ignore($item->id),
            ],
            'product_variant_id' => ['required', 'exists:product_variants,id'],
            'shipped_qty' => ['required', 'integer', 'min:1'],
        ]);

        $item->update($data);

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', 'Shipment item updated successfully.');
    }

    public function destroy(Shipment $shipment, ShipmentItem $item)
    {
        $item->delete();

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', 'Shipment item deleted successfully.');
    }
}
