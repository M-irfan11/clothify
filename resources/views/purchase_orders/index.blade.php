@extends('layout.master')

@section('head')
    <style>
        .po-page { --po-purple: #7041a5; --po-purple-soft: #f0e9f8; --po-ink: #242136; --po-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .po-page .po-topbar, .po-page .po-card, .po-page .po-stat, .po-page .po-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .po-page .po-topbar { padding: 24px 28px; }
        .po-page .po-eyebrow { color: var(--po-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .po-page h1, .po-page h5, .po-page .po-value { color: var(--po-ink); }
        .po-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .po-page .po-meta { color: var(--po-muted); font-size: 13px; }
        .po-page .po-primary { box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .po-page .po-section-title { align-items: center; display: flex; gap: 12px; }
        .po-page .po-section-icon { align-items: center; background: var(--po-purple-soft); border-radius: 10px; color: var(--po-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; }
        .po-page .po-badge { border-radius: 999px; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; }
        .po-page .po-stat { min-height: 112px; padding: 18px 20px; }
        .po-page .po-stat-icon { align-items: center; background: var(--po-purple-soft); border-radius: 11px; color: var(--po-purple); display: flex; height: 38px; justify-content: center; width: 38px; }
        .po-page .po-label { color: var(--po-muted); font-size: 11px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
        .po-page .po-value { font-size: 22px; font-weight: 700; }
        .po-page .po-card { overflow: hidden; }
        .po-page .po-card-header { align-items: center; border-bottom: 1px solid #eeeaf3; display: flex; justify-content: space-between; padding: 20px 24px; }
        .po-page .po-table-wrap { overflow-x: auto; }
        .po-page .po-table { min-width: 980px; }
        .po-page .po-table thead th { background: #fbfaff; border-bottom: 1px solid #eeeaf3; color: var(--po-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; padding: 14px 20px; text-transform: uppercase; white-space: nowrap; }
        .po-page .po-table tbody td { border-bottom: 1px solid #f0edf4; color: #4f4a5d; font-size: 13px; padding: 16px 20px; vertical-align: middle; }
        .po-page .po-table tbody tr:last-child td { border-bottom: 0; }
        .po-page .po-table tbody tr:hover { background: #fcfaff; }
        .po-page .po-name { color: var(--po-ink); font-weight: 700; }
        .po-page .po-sub { color: var(--po-muted); font-size: 11px; }
        .po-page .po-action { align-items: center; background: transparent; border: 1px solid #e5e0eb; border-radius: 8px; color: #5e566d; display: inline-flex; height: 31px; justify-content: center; padding: 0 9px; }
        .po-page .po-action:hover { background: var(--po-purple-soft); color: var(--po-purple); }
        .po-page .po-empty { color: var(--po-muted); padding: 48px 20px !important; }
        @media (max-width: 767.98px) { .po-page .po-card-header { align-items: flex-start; flex-direction: column; gap: 14px; } }
        @media (max-width: 767.98px) { .po-page .po-topbar, .po-page .po-card { padding: 20px; } }
        .po-page .po-badge { background: #eeeaf3; color: #5e566d; }
        .po-page .po-status-draft { background: #eeeaf3; color: #5e566d; }
        .po-page .po-status-pending { background: #fff3d9; color: #966500; }
        .po-page .po-status-approved { background: #e3f0ff; color: #1f5fa8; }
        .po-page .po-status-ordered { background: #f0e9f8; color: #7041a5; }
        .po-page .po-status-sent { background: #f0e9f8; color: #7041a5; }
        .po-page .po-status-confirmed { background: #e3f0ff; color: #1f5fa8; }
        .po-page .po-status-partially_received { background: #e0f5f5; color: #157a7a; }
        .po-page .po-status-received { background: #dff3ea; color: #1b7a4b; }
        .po-page .po-status-completed { background: #d4f1df; color: #146c3c; }
        .po-page .po-status-cancelled { background: #fde4e4; color: #b42318; }
        .po-page .po-pay-unpaid { background: #fde4e4; color: #b42318; }
        .po-page .po-pay-partial { background: #fff3d9; color: #966500; }
        .po-page .po-pay-paid { background: #d4f1df; color: #146c3c; }
    </style>
@endsection

@section('content')
    <div class="po-page container-fluid px-3 px-lg-4 py-4">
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
                    <h1 class="mb-0">Purchase Orders</h1>
                    <p class="po-meta mb-0 mt-2">Manage raw material purchase orders, receiving progress and supplier payments in one place.</p>
                </div>
                <a href="{{ route('purchase_orders.create') }}" class="btn so-primary mb-0 px-3"><span class="material-symbols-rounded align-middle me-1" style="font-size: 18px;">add</span>New purchase order</a>
            </div>
        </div>

        @php
            $orderCount = $purchaseOrders->total();
            $pageTotal  = $purchaseOrders->getCollection()->sum('total_amount');
            $pagePaid   = $purchaseOrders->getCollection()->sum('paid_amount');
            $pageDue    = $pageTotal - $pagePaid;
        @endphp

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3"><div class="po-stat d-flex align-items-center gap-3"><div class="po-stat-icon"><span class="material-symbols-rounded">receipt_long</span></div><div><div class="po-label">Total orders</div><div class="po-value">{{ number_format($orderCount) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="po-stat d-flex align-items-center gap-3"><div class="po-stat-icon"><span class="material-symbols-rounded">payments</span></div><div><div class="po-label">Order value (page)</div><div class="po-value">{{ number_format((float) $pageTotal, 2) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="po-stat d-flex align-items-center gap-3"><div class="po-stat-icon"><span class="material-symbols-rounded">account_balance_wallet</span></div><div><div class="po-label">Paid (page)</div><div class="po-value">{{ number_format((float) $pagePaid, 2) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="po-stat d-flex align-items-center gap-3"><div class="po-stat-icon"><span class="material-symbols-rounded">pending_actions</span></div><div><div class="po-label">Due (page)</div><div class="po-value">{{ number_format((float) $pageDue, 2) }}</div></div></div></div>
        </div>

        <div class="po-card">
            <div class="po-card-header"><div><h5 class="mb-1">Purchase order list</h5><p class="po-meta mb-0">{{ $purchaseOrders->total() }} records found</p></div><div class="po-meta">Page {{ $purchaseOrders->currentPage() }} of {{ $purchaseOrders->lastPage() }}</div></div>
            <div class="po-table-wrap">
                <table class="table po-table align-items-center mb-0">
                    <thead><tr><th>Order</th><th>Supplier</th><th>Warehouse</th><th>Dates</th><th>Total</th><th>Paid / Due</th><th>Payment</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                        @forelse ($purchaseOrders as $purchaseOrder)
                            <tr>
                                <td><a class="po-name d-block" href="{{ route('purchase_orders.show', $purchaseOrder) }}">{{ $purchaseOrder->po_no }}</a><span class="po-sub">SO: {{ $purchaseOrder->so_no ?? '—' }}</span></td>
                                <td><span class="po-name d-block">{{ $purchaseOrder->supplier->company_name ?? '—' }}</span><span class="po-sub">{{ $purchaseOrder->supplier->supplier_code ?? '' }}</span></td>
                                <td>{{ $purchaseOrder->warehouse->warehouse_name ?? $purchaseOrder->warehouse->name ?? '—' }}</td>
                                <td>{{ $purchaseOrder->order_date?->format('d M Y') }}<span class="po-sub d-block">Expected {{ $purchaseOrder->expected_date?->format('d M Y') }}</span></td>
                                <td class="font-weight-bold">{{ number_format((float) $purchaseOrder->total_amount, 2) }}</td>
                                <td>{{ number_format((float) $purchaseOrder->paid_amount, 2) }}<span class="po-sub d-block">Due {{ number_format((float) ($purchaseOrder->total_amount - $purchaseOrder->paid_amount), 2) }}</span></td>
                                <td><span class="po-badge po-pay-{{ $purchaseOrder->payment_status }}">{{ $purchaseOrder->payment_status_label }}</span></td>
                                <td><span class="po-badge po-status-{{ $purchaseOrder->status }}">{{ $purchaseOrder->status_label }}</span></td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('purchase_orders.show', $purchaseOrder) }}" class="po-action me-1" title="View" aria-label="View purchase order"><span class="material-symbols-rounded" style="font-size: 17px;">visibility</span></a>
                                    <a href="{{ route('purchase_orders.edit', $purchaseOrder) }}" class="po-action me-1" title="Edit" aria-label="Edit purchase order"><span class="material-symbols-rounded" style="font-size: 17px;">edit</span></a>
                                    <form action="{{ route('purchase_orders.destroy', $purchaseOrder) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button type="submit" class="po-action" title="Delete" aria-label="Delete purchase order" onclick="return confirm('Delete this purchase order?')"><span class="material-symbols-rounded" style="font-size: 17px;">delete</span></button></form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="po-empty text-center">No purchase orders found. Create your first purchase order to get started.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($purchaseOrders->hasPages())<div class="border-top px-4 py-3">{{ $purchaseOrders->links('pagination::bootstrap-5') }}</div>@endif
        </div>
    </div>
@endsection
