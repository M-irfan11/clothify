@extends('layout.master')

@section('head')
    <style>
        .poi-page { --po-purple: #7041a5; --po-purple-soft: #f0e9f8; --po-ink: #242136; --po-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .poi-page .po-topbar, .poi-page .po-card, .poi-page .po-stat, .poi-page .po-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .poi-page .po-topbar { padding: 24px 28px; }
        .poi-page .po-eyebrow { color: var(--po-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .poi-page h1, .poi-page h5, .poi-page .po-value { color: var(--po-ink); }
        .poi-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .poi-page .po-meta { color: var(--po-muted); font-size: 13px; }
        .poi-page .po-primary { background: var(--po-purple); border-color: var(--po-purple); color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .poi-page .po-primary:hover { background: #5f3590; border-color: #5f3590; color: #fff; }
        .poi-page .po-section-title { align-items: center; display: flex; gap: 12px; }
        .poi-page .po-section-icon { align-items: center; background: var(--po-purple-soft); border-radius: 10px; color: var(--po-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; flex-shrink: 0; }
        .poi-page .po-badge { background: #eeeaf3; border-radius: 999px; color: #5e566d; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; }
        .poi-page .po-badge-success { background: #d4f1df; color: #146c3c; }
        .poi-page .po-badge-danger { background: #fde4e4; color: #b42318; }
        .poi-page .po-badge-warning { background: #fff3d9; color: #966500; }
        .poi-page .po-badge-info { background: #e3f0ff; color: #1f5fa8; }
        .poi-page .po-stat { min-height: 112px; padding: 18px 20px; }
        .poi-page .po-stat-icon { align-items: center; background: var(--po-purple-soft); border-radius: 11px; color: var(--po-purple); display: flex; height: 38px; justify-content: center; width: 38px; }
        .poi-page .po-label { color: var(--po-muted); font-size: 11px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
        .poi-page .po-value { font-size: 22px; font-weight: 700; }
        .poi-page .po-card { overflow: hidden; }
        .poi-page .po-card-header { align-items: center; border-bottom: 1px solid #eeeaf3; display: flex; justify-content: space-between; padding: 20px 24px; }
        .poi-page .po-table-wrap { overflow-x: auto; }
        .poi-page .po-table { min-width: 980px; }
        .poi-page .po-table thead th { background: #fbfaff; border-bottom: 1px solid #eeeaf3; color: var(--po-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; padding: 14px 20px; text-transform: uppercase; white-space: nowrap; }
        .poi-page .po-table tbody td { border-bottom: 1px solid #f0edf4; color: #4f4a5d; font-size: 13px; padding: 16px 20px; vertical-align: middle; }
        .poi-page .po-table tbody tr:last-child td { border-bottom: 0; }
        .poi-page .po-table tbody tr:hover { background: #fcfaff; }
        .poi-page .po-name { color: var(--po-ink); font-weight: 700; }
        .poi-page .po-sub { color: var(--po-muted); font-size: 11px; }
        .poi-page .po-progress { background: #eeeaf3; border-radius: 999px; height: 6px; margin-top: 6px; overflow: hidden; width: 110px; }
        .poi-page .po-progress > span { background: var(--po-purple); display: block; height: 100%; }
        .poi-page .po-progress.done > span { background: #1b7a4b; }
        .poi-page .po-action { align-items: center; background: transparent; border: 1px solid #e5e0eb; border-radius: 8px; color: #5e566d; display: inline-flex; height: 31px; justify-content: center; padding: 0 9px; }
        .poi-page .po-action:hover { background: var(--po-purple-soft); color: var(--po-purple); }
        .poi-page .po-empty { color: var(--po-muted); padding: 48px 20px !important; }
        @media (max-width: 767.98px) { .poi-page .po-card-header { align-items: flex-start; flex-direction: column; gap: 14px; } }
        @media (max-width: 767.98px) { .poi-page .po-topbar, .poi-page .po-card { padding: 20px; } }
    </style>
@endsection

@section('content')
    <div class="poi-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif

        <div class="po-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="po-eyebrow mb-2">Procurement</div>
                    <h1 class="mb-0">Purchase Order Items</h1>
                    <p class="po-meta mb-0 mt-2">Manage material lines of purchase orders with ordered, received and QC quantities in one place.</p>
                </div>
                <a href="{{ route('purchase_order_items.create') }}" class="btn po-primary mb-0 px-3"><span class="material-symbols-rounded align-middle me-1" style="font-size: 18px;">add</span>Add PO item</a>
            </div>
        </div>

        @php
            $itemCount    = $purchaseOrderItems->total();
            $pageOrdered  = $purchaseOrderItems->getCollection()->sum('ordered_qty');
            $pageReceived = $purchaseOrderItems->getCollection()->sum('received_qty');
            $pageRejected = $purchaseOrderItems->getCollection()->sum('rejected_qty');
            $pageValue    = $purchaseOrderItems->getCollection()->sum('line_total');
        @endphp

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3"><div class="po-stat d-flex align-items-center gap-3"><div class="po-stat-icon"><span class="material-symbols-rounded">list_alt</span></div><div><div class="po-label">Total items</div><div class="po-value">{{ number_format($itemCount) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="po-stat d-flex align-items-center gap-3"><div class="po-stat-icon"><span class="material-symbols-rounded">shopping_cart_checkout</span></div><div><div class="po-label">Ordered qty (page)</div><div class="po-value">{{ number_format((float) $pageOrdered, 3) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="po-stat d-flex align-items-center gap-3"><div class="po-stat-icon"><span class="material-symbols-rounded">inventory_2</span></div><div><div class="po-label">Received qty (page)</div><div class="po-value">{{ number_format((float) $pageReceived, 3) }}</div><div class="po-meta">Rejected {{ number_format((float) $pageRejected, 3) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="po-stat d-flex align-items-center gap-3"><div class="po-stat-icon"><span class="material-symbols-rounded">payments</span></div><div><div class="po-label">Line value (page)</div><div class="po-value">{{ number_format((float) $pageValue, 2) }}</div></div></div></div>
        </div>

        <div class="po-card">
            <div class="po-card-header"><div><h5 class="mb-1">PO item list</h5><p class="po-meta mb-0">{{ $purchaseOrderItems->total() }} records found</p></div><div class="po-meta">Page {{ $purchaseOrderItems->currentPage() }} of {{ $purchaseOrderItems->lastPage() }}</div></div>
            <div class="po-table-wrap">
                <table class="table po-table align-items-center mb-0">
                    <thead><tr><th>Material</th><th>Purchase order</th><th>Ordered</th><th>Received</th><th>Accepted / Rejected</th><th>Unit price</th><th>Line total</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                        @forelse ($purchaseOrderItems as $purchaseOrderItem)
                            @php
                                $ordered  = (float) $purchaseOrderItem->ordered_qty;
                                $received = (float) $purchaseOrderItem->received_qty;
                                $percent  = $ordered > 0 ? min(100, round($received / $ordered * 100)) : 0;
                            @endphp
                            <tr>
                                <td><a class="po-name d-block" href="{{ route('purchase_order_items.show', $purchaseOrderItem) }}">{{ $purchaseOrderItem->material->material_name ?? '—' }}</a><span class="po-sub">{{ $purchaseOrderItem->material->material_code ?? '' }}</span></td>
                                <td><a class="po-name d-block" href="{{ route('purchase_orders.show', $purchaseOrderItem->purchase_order_id) }}">{{ $purchaseOrderItem->purchaseOrder->po_no ?? '#'.$purchaseOrderItem->purchase_order_id }}</a><span class="po-sub">{{ $purchaseOrderItem->purchaseOrder->supplier->company_name ?? '' }}</span></td>
                                <td class="font-weight-bold">{{ number_format($ordered, 3) }}</td>
                                <td>{{ number_format($received, 3) }}<div class="po-progress {{ $percent >= 100 ? 'done' : '' }}"><span style="width: {{ $percent }}%"></span></div><span class="po-sub">{{ $percent }}% received</span></td>
                                <td><span class="po-badge po-badge-success">{{ number_format((float) $purchaseOrderItem->accepted_qty, 3) }}</span> <span class="po-badge {{ $purchaseOrderItem->rejected_qty > 0 ? 'po-badge-danger' : '' }}">{{ number_format((float) $purchaseOrderItem->rejected_qty, 3) }}</span></td>
                                <td>{{ number_format((float) $purchaseOrderItem->unit_price, 2) }}</td>
                                <td class="po-name">{{ number_format((float) $purchaseOrderItem->line_total, 2) }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('purchase_order_items.show', $purchaseOrderItem) }}" class="po-action me-1" title="View" aria-label="View PO item"><span class="material-symbols-rounded" style="font-size: 17px;">visibility</span></a>
                                    <a href="{{ route('purchase_order_items.edit', $purchaseOrderItem) }}" class="po-action me-1" title="Edit" aria-label="Edit PO item"><span class="material-symbols-rounded" style="font-size: 17px;">edit</span></a>
                                    <form action="{{ route('purchase_order_items.destroy', $purchaseOrderItem) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button type="submit" class="po-action" title="Delete" aria-label="Delete PO item" onclick="return confirm('Delete this PO item?')"><span class="material-symbols-rounded" style="font-size: 17px;">delete</span></button></form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="po-empty text-center">No purchase order items found. Add your first PO item to get started.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($purchaseOrderItems->hasPages())<div class="border-top px-4 py-3">{{ $purchaseOrderItems->links('pagination::bootstrap-5') }}</div>@endif
        </div>
    </div>
@endsection