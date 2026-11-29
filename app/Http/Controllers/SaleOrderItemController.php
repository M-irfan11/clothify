<?php

namespace App\Http\Controllers;

use App\Models\ProductVariant;
use App\Models\SaleOrderItem;
use App\Models\SalesOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SaleOrderItemController extends Controller
{
    public function index(?SalesOrder $salesOrder = null): View
    {
        $items = $salesOrder
            ? $salesOrder->items()->with('productVariant')->latest()->paginate(15)
            : SaleOrderItem::query()->with(['salesOrder', 'productVariant'])->latest()->paginate(15);

        return view('sale_order_item.index', compact('salesOrder', 'items'));
    }

    public function create(?SalesOrder $salesOrder = null): View
    {
        $variants = ProductVariant::orderBy('id')->get();
        $salesOrders = SalesOrder::latest()->get();

        return view('sale_order_item.create', compact('salesOrder', 'salesOrders', 'variants'));
    }

    public function show(SalesOrder $salesOrder, SaleOrderItem $item): View
    {
        $item->load('productVariant');

        return view('sale_order_item.show', compact('salesOrder', 'item'));
    }

    public function store(Request $request, ?SalesOrder $salesOrder = null): RedirectResponse
    {
        $isStandalone = $salesOrder === null;
        $rules = $this->rules();

        if ($isStandalone) {
            $rules['sales_order_id'] = ['required', 'exists:sales_orders,id'];
        }

        $validated = $request->validate($rules);

        if ($isStandalone) {
            $salesOrder = SalesOrder::findOrFail($validated['sales_order_id']);
            unset($validated['sales_order_id']);
        }

        $validated['line_total'] = $this->lineTotal($validated);

        $salesOrder->items()->create($validated);

        return $isStandalone
            ? redirect()->route('sales_order_items.index')->with('success', 'Item added successfully.')
            : redirect()->route('sales_orders.items.index', $salesOrder)->with('success', 'Item added successfully.');
    }

    public function edit(SalesOrder $salesOrder, SaleOrderItem $item): View
    {
        $variants = ProductVariant::orderBy('id')->get();

        return view('sale_order_item.edit', compact('salesOrder', 'item', 'variants'));
    }

    public function update(Request $request, SalesOrder $salesOrder, SaleOrderItem $item): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $validated['line_total'] = $this->lineTotal($validated);

        $item->update($validated);

        return redirect()
            ->route('sales_orders.items.index', $salesOrder)
            ->with('success', 'Item updated successfully.');
    }

    public function destroy(SalesOrder $salesOrder, SaleOrderItem $item): RedirectResponse
    {
        $item->delete();

        return redirect()
            ->route('sales_orders.items.index', $salesOrder)
            ->with('success', 'Item deleted successfully.');
    }

    private function rules(): array
    {
        return [
            'product_variant_id' => ['required', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'reserved_qty' => ['required', 'integer', 'min:0', 'lte:quantity'],
            'shipped_qty' => ['required', 'integer', 'min:0', 'lte:quantity'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'discount_percent' => ['required', 'numeric', 'min:0', 'max:100'],
        ];
    }

    /**
     * Calculate the discounted total for one sales order item.
     *
     * @param  array{quantity: int|string, unit_price: int|float|string, discount_percent: int|float|string}  $item
     */
    private function lineTotal(array $item): float
    {
        return round(
            (float) $item['quantity']
                * (float) $item['unit_price']
                * (1 - ((float) $item['discount_percent'] / 100)),
            2,
        );
    }
}
