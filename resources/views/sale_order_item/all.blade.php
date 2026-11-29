@extends('layout.master')

@section('content')
<div class="container-fluid crud-page py-4">
    <div class="mb-3">
        <h4 class="mb-1">Sales Order Items</h4>
        <p class="text-sm text-secondary mb-0">Manage items from all sales orders.</p>
    </div>

    <div class="card crud-list-card">
        <div class="card-header bg-white border-0 px-4 pt-4 pb-3">
            <h6 class="mb-1">Sales Order Item List</h6>
            <p class="text-xs text-secondary mb-0">Review ordered, reserved and shipped quantities</p>
        </div>
        <div class="card-body px-0 pb-2">
            <div class="table-responsive">
                <table class="table align-items-center mb-0">
                    <thead>
                        <tr>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Sales Order / Product</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Quantity</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Reserved</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Shipped</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Unit Price</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Line Total</th>
                            <th class="text-secondary opacity-7"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $item)
                            <tr>
                                <td>
                                    <a class="text-sm font-weight-bold mb-0" href="{{ route('sales_orders.items.show', [$item->salesOrder, $item]) }}">
                                        {{ $item->productVariant->sku ?? $item->productVariant->name ?? '#'.$item->product_variant_id }}
                                    </a>
                                    <p class="text-xs text-secondary mb-0">SO: {{ $item->salesOrder->order_no ?? '#'.$item->sales_order_id }}</p>
                                </td>
                                <td class="text-sm">{{ number_format($item->quantity) }}</td>
                                <td class="text-sm">{{ number_format($item->reserved_qty) }}</td>
                                <td class="text-sm">{{ number_format($item->shipped_qty) }}</td>
                                <td class="text-sm">{{ number_format((float) $item->unit_price, 2) }}</td>
                                <td class="text-sm font-weight-bold">{{ number_format((float) $item->line_total, 2) }}</td>
                                <td class="align-middle text-end">
                                    <a href="{{ route('sales_orders.items.show', [$item->salesOrder, $item]) }}" class="btn btn-sm btn-action-view mb-0 me-1">View</a>
                                    <a href="{{ route('sales_orders.items.edit', [$item->salesOrder, $item]) }}" class="btn btn-sm btn-action-edit mb-0">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-secondary py-4">No sales order items found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 pt-3">
                {{ $items->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
