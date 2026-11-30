@extends('layout.master')

@section('head')
    <style>
        .so-page { --so-purple: #7041a5; --so-purple-soft: #f0e9f8; --so-ink: #242136; --so-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .so-page .so-topbar, .so-page .so-card, .so-page .so-stat, .so-page .so-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .so-page .so-topbar { padding: 24px 28px; }
        .so-page .so-eyebrow { color: var(--so-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .so-page h1, .so-page h5, .so-page .so-value { color: var(--so-ink); }
        .so-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .so-page .so-meta { color: var(--so-muted); font-size: 13px; }
        .so-page .so-primary { box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .so-page .so-section-title { align-items: center; display: flex; gap: 12px; }
        .so-page .so-section-icon { align-items: center; background: var(--so-purple-soft); border-radius: 10px; color: var(--so-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; }
        .so-page .so-badge { border-radius: 999px; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; background: var(--so-purple-soft); color: var(--so-purple); }
        .so-page .so-side-card { padding: 22px; }
        .so-page .so-stat { min-height: 112px; padding: 18px 20px; }
        .so-page .so-stat-icon { align-items: center; background: var(--so-purple-soft); border-radius: 11px; color: var(--so-purple); display: flex; height: 38px; justify-content: center; width: 38px; }
        .so-page .so-label { color: var(--so-muted); font-size: 11px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
        .so-page .so-value { font-size: 22px; font-weight: 700; }
        .so-page .so-card { overflow: hidden; }
        .so-page .so-card-header { align-items: center; border-bottom: 1px solid #eeeaf3; display: flex; justify-content: space-between; padding: 20px 24px; }
        .so-page .so-table-wrap { overflow-x: auto; }
        .so-page .so-table { min-width: 760px; }
        .so-page .so-table thead th { background: #fbfaff; border-bottom: 1px solid #eeeaf3; color: var(--so-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; padding: 14px 20px; text-transform: uppercase; white-space: nowrap; }
        .so-page .so-table tbody td { border-bottom: 1px solid #f0edf4; color: #4f4a5d; font-size: 13px; padding: 16px 20px; vertical-align: middle; }
        .so-page .so-table tbody tr:last-child td { border-bottom: 0; }
        .so-page .so-table tbody tr:hover { background: #fcfaff; }
        .so-page .so-name { color: var(--so-ink); font-weight: 700; }
        .so-page .so-sub { color: var(--so-muted); font-size: 11px; }
        .so-page .so-action { align-items: center; background: transparent; border: 1px solid #e5e0eb; border-radius: 8px; color: #5e566d; display: inline-flex; height: 31px; justify-content: center; padding: 0 9px; }
        .so-page .so-action:hover { background: var(--so-purple-soft); color: var(--so-purple); }
        .so-page .so-empty { color: var(--so-muted); padding: 48px 20px !important; }
        @media (max-width: 767.98px) { .so-page .so-card-header { align-items: flex-start; flex-direction: column; gap: 14px; } }
        @media (max-width: 767.98px) { .so-page .so-topbar, .so-page .so-card { padding: 20px; } }
    </style>
@endsection

@section('content')
@php
    $shipLabel = $shipment?->shipment_no ?? 'All';
@endphp
    <div class="so-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif

        <div class="so-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="so-eyebrow mb-2">Shipments / Items</div>
                    <h1 class="mb-0">Shipment {{ $shipLabel }} items</h1>
                    <p class="so-meta mb-0 mt-2">Products and quantities included in shipments.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    @if ($shipment)
                        <a href="{{ route('shipments.show', $shipment) }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">arrow_back</span>Back to shipment</a>
                        <a href="{{ route('shipments.items.create', $shipment) }}" class="btn so-primary mb-0 px-3"><span class="material-symbols-rounded align-middle me-1" style="font-size: 18px;">add</span>Add item</a>
                    @else
                        <a href="{{ route('shipment_items.create') }}" class="btn so-primary mb-0 px-3"><span class="material-symbols-rounded align-middle me-1" style="font-size: 18px;">add</span>Add shipment item</a>
                    @endif
                </div>
            </div>
        </div>

        @php
            $itemCount = $items->total();
            $pageQty   = $items->getCollection()->sum('shipped_qty');
        @endphp

        <div class="row g-3 mb-4">
            <div class="col-sm-6"><div class="so-stat d-flex align-items-center gap-3"><div class="so-stat-icon"><span class="material-symbols-rounded">inventory_2</span></div><div><div class="so-label">Total items</div><div class="so-value">{{ number_format($itemCount) }}</div></div></div></div>
            <div class="col-sm-6"><div class="so-stat d-flex align-items-center gap-3"><div class="so-stat-icon"><span class="material-symbols-rounded">local_shipping</span></div><div><div class="so-label">Shipped qty (page)</div><div class="so-value">{{ number_format($pageQty) }}</div></div></div></div>
        </div>

        <div class="so-card">
            <div class="so-card-header"><div><h5 class="mb-1">Item list</h5><p class="so-meta mb-0">{{ $items->total() }} records found</p></div><div class="so-meta">Page {{ $items->currentPage() }} of {{ $items->lastPage() }}</div></div>
            <div class="so-table-wrap">
                <table class="table so-table align-items-center mb-0">
                    <thead><tr><th>#</th><th>Sales order item</th><th>Product variant</th><th>Shipped qty</th><th>Added</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                        @forelse ($items as $item)
                            @php($itemShipment = $shipment ?? $item->shipment)
                            <tr>
                                <td>{{ $items->firstItem() + $loop->index }}</td>
                                <td><a class="so-name d-block" href="{{ route('shipments.items.show', [$itemShipment, $item]) }}">{{ $item->salesOrderItem->salesOrder->order_no ?? 'Order item #' . $item->sales_order_item_id }}</a><span class="so-sub">Item ID: {{ $item->sales_order_item_id }}</span></td>
                                <td><span class="so-name d-block">{{ $item->productVariant->sku ?? $item->productVariant->name ?? '#' . $item->product_variant_id }}</span><span class="so-sub">Variant ID: {{ $item->product_variant_id }}</span></td>
                                <td><span class="so-badge">{{ number_format($item->shipped_qty) }} pcs</span></td>
                                <td>{{ $item->created_at?->format('d M Y') }}<span class="so-sub d-block">{{ $item->created_at?->format('h:i A') }}</span></td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('shipments.items.show', [$itemShipment, $item]) }}" class="so-action me-1" title="View" aria-label="View item"><span class="material-symbols-rounded" style="font-size: 17px;">visibility</span></a>
                                    <a href="{{ route('shipments.items.edit', [$itemShipment, $item]) }}" class="so-action me-1" title="Edit" aria-label="Edit item"><span class="material-symbols-rounded" style="font-size: 17px;">edit</span></a>
                                    <form action="{{ route('shipments.items.destroy', [$itemShipment, $item]) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button type="submit" class="so-action" title="Delete" aria-label="Delete shipment item" onclick="return confirm('Delete this shipment item?')"><span class="material-symbols-rounded" style="font-size: 17px;">delete</span></button></form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="so-empty text-center">No items found. Add the first item to this shipment.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($items->hasPages())<div class="border-top px-4 py-3">{{ $items->links('pagination::bootstrap-5') }}</div>@endif
        </div>
    </div>
@endsection
