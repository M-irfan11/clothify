@extends('layout.master')

@section('head')
    <style>
        .pr-page { --pr-purple: #7041a5; --pr-purple-soft: #f0e9f8; --pr-ink: #242136; --pr-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .pr-page .pr-topbar, .pr-page .pr-card, .pr-page .pr-stat, .pr-page .pr-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .pr-page .pr-topbar { padding: 24px 28px; }
        .pr-page .pr-eyebrow { color: var(--pr-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .pr-page h1, .pr-page h5, .pr-page .pr-value { color: var(--pr-ink); }
        .pr-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .pr-page .pr-meta { color: var(--pr-muted); font-size: 13px; }
        .pr-page .pr-primary { background: var(--pr-purple); border-color: var(--pr-purple); color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .pr-page .pr-primary:hover, .pr-page .pr-primary:focus { background: #5f3590; border-color: #5f3590; color: #fff; }
        .pr-page .pr-section-title { align-items: center; display: flex; gap: 12px; }
        .pr-page .pr-section-icon { align-items: center; background: var(--pr-purple-soft); border-radius: 10px; color: var(--pr-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; }
        .pr-page .pr-badge { background: #eeeaf3; border-radius: 999px; color: #5e566d; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; }
        .pr-page .pr-status-planned { background: #eeeaf3; color: #5e566d; }
        .pr-page .pr-status-in_progress { background: #e3f0ff; color: #1f5fa8; }
        .pr-page .pr-status-completed { background: #d4f1df; color: #146c3c; }
        .pr-page .pr-status-cancelled { background: #fde4e4; color: #b42318; }
        .pr-page .pr-progress { background: #eeeaf3; border-radius: 999px; height: 6px; overflow: hidden; width: 100%; }
        .pr-page .pr-progress-bar { background: var(--pr-purple); border-radius: 999px; height: 100%; }
        @media (max-width: 767.98px) { .pr-page .pr-topbar, .pr-page .pr-card { padding: 20px; } }
        .pr-page .pr-stat { min-height: 112px; padding: 18px 20px; }
        .pr-page .pr-stat-icon { align-items: center; background: var(--pr-purple-soft); border-radius: 11px; color: var(--pr-purple); display: flex; height: 38px; justify-content: center; width: 38px; }
        .pr-page .pr-label { color: var(--pr-muted); font-size: 11px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
        .pr-page .pr-value { font-size: 22px; font-weight: 700; }
        .pr-page .pr-card { overflow: hidden; }
        .pr-page .pr-card-header { align-items: center; border-bottom: 1px solid #eeeaf3; display: flex; justify-content: space-between; padding: 20px 24px; }
        .pr-page .pr-table-wrap { overflow-x: auto; }
        .pr-page .pr-table { min-width: 980px; }
        .pr-page .pr-table thead th { background: #fbfaff; border-bottom: 1px solid #eeeaf3; color: var(--pr-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; padding: 14px 20px; text-transform: uppercase; white-space: nowrap; }
        .pr-page .pr-table tbody td { border-bottom: 1px solid #f0edf4; color: #4f4a5d; font-size: 13px; padding: 16px 20px; vertical-align: middle; }
        .pr-page .pr-table tbody tr:last-child td { border-bottom: 0; }
        .pr-page .pr-table tbody tr:hover { background: #fcfaff; }
        .pr-page .pr-name { color: var(--pr-ink); font-weight: 700; }
        .pr-page .pr-sub { color: var(--pr-muted); font-size: 11px; }
        .pr-page .pr-action { align-items: center; background: transparent; border: 1px solid #e5e0eb; border-radius: 8px; color: #5e566d; display: inline-flex; height: 31px; justify-content: center; padding: 0 9px; }
        .pr-page .pr-action:hover { background: var(--pr-purple-soft); color: var(--pr-purple); }
        .pr-page .pr-empty { color: var(--pr-muted); padding: 48px 20px !important; }
        @media (max-width: 767.98px) { .pr-page .pr-card-header { align-items: flex-start; flex-direction: column; gap: 14px; } }
    </style>
@endsection

@section('content')
    <div class="pr-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif

        <div class="pr-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="pr-eyebrow mb-2">Production</div>
                    <h1 class="mb-0">Production Orders</h1>
                    <p class="pr-meta mb-0 mt-2">Plan production runs, track produced quantity and monitor wastage in one place.</p>
                </div>
                <a href="{{ route('production-orders.create') }}" class="btn pr-primary mb-0 px-3"><span class="material-symbols-rounded align-middle me-1" style="font-size: 18px;">add</span>New production order</a>
            </div>
        </div>

        @php
            $orderCount   = $orders->total();
            $pagePlanned  = $orders->getCollection()->sum('planned_qty');
            $pageProduced = $orders->getCollection()->sum('produced_qty');
            $pageWastage  = $orders->getCollection()->sum('wastage_qty');
        @endphp

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3"><div class="pr-stat d-flex align-items-center gap-3"><div class="pr-stat-icon"><span class="material-symbols-rounded">factory</span></div><div><div class="pr-label">Total orders</div><div class="pr-value">{{ number_format($orderCount) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="pr-stat d-flex align-items-center gap-3"><div class="pr-stat-icon"><span class="material-symbols-rounded">event_note</span></div><div><div class="pr-label">Planned qty (page)</div><div class="pr-value">{{ number_format($pagePlanned) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="pr-stat d-flex align-items-center gap-3"><div class="pr-stat-icon"><span class="material-symbols-rounded">inventory_2</span></div><div><div class="pr-label">Produced (page)</div><div class="pr-value">{{ number_format($pageProduced) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="pr-stat d-flex align-items-center gap-3"><div class="pr-stat-icon"><span class="material-symbols-rounded">delete_sweep</span></div><div><div class="pr-label">Wastage (page)</div><div class="pr-value">{{ number_format($pageWastage) }}</div></div></div></div>
        </div>

        <div class="pr-card">
            <div class="pr-card-header"><div><h5 class="mb-1">Production order list</h5><p class="pr-meta mb-0">{{ $orders->total() }} records found</p></div><div class="pr-meta">Page {{ $orders->currentPage() }} of {{ $orders->lastPage() }}</div></div>
            <div class="pr-table-wrap">
                <table class="table pr-table align-items-center mb-0">
                    <thead><tr><th>Order</th><th>Product</th><th>Warehouse</th><th>Schedule</th><th>Quantity</th><th>Progress</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                        @forelse ($orders as $order)
                            @php $pct = $order->planned_qty > 0 ? min(100, (int) round($order->produced_qty / $order->planned_qty * 100)) : 0; @endphp
                            <tr>
                                <td><a class="pr-name d-block" href="{{ route('production-orders.show', $order) }}">{{ $order->production_no }}</a><span class="pr-sub">{{ $order->created_at?->format('d M Y') }}</span></td>
                                <td><span class="pr-name d-block">{{ $order->productVariant->name ?? ('Variant #' . $order->product_variant_id) }}</span></td>
                                <td>{{ $order->sourceWarehouse->warehouse_name ?? $order->sourceWarehouse->name ?? '—' }}</td>
                                <td>{{ $order->start_date?->format('d M Y') }}<span class="pr-sub d-block">Due {{ $order->due_date?->format('d M Y') }}</span></td>
                                <td class="font-weight-bold">{{ number_format($order->planned_qty) }}<span class="pr-sub d-block">{{ number_format($order->produced_qty) }} produced · {{ number_format($order->wastage_qty) }} wastage</span></td>
                                <td style="min-width: 130px;"><div class="pr-progress"><div class="pr-progress-bar" style="width: {{ $pct }}%;"></div></div><span class="pr-sub d-block mt-1">{{ $pct }}% complete</span></td>
                                <td><span class="pr-badge pr-status-{{ $order->status }}">{{ $order->status_label }}</span></td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('production-orders.show', $order) }}" class="pr-action me-1" title="View" aria-label="View production order"><span class="material-symbols-rounded" style="font-size: 17px;">visibility</span></a>
                                    <a href="{{ route('production-orders.edit', $order) }}" class="pr-action me-1" title="Edit" aria-label="Edit production order"><span class="material-symbols-rounded" style="font-size: 17px;">edit</span></a>
                                    <form action="{{ route('production-orders.destroy', $order) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button type="submit" class="pr-action" title="Delete" aria-label="Delete production order" onclick="return confirm('Delete this production order?')"><span class="material-symbols-rounded" style="font-size: 17px;">delete</span></button></form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="pr-empty text-center">No production orders found. Create your first production order to get started.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($orders->hasPages())<div class="border-top px-4 py-3">{{ $orders->links('pagination::bootstrap-5') }}</div>@endif
        </div>
    </div>
@endsection