@extends('layout.master')

@section('head')
    <style>
        .pr-view-page { --pr-purple: #7041a5; --pr-purple-soft: #f0e9f8; --pr-ink: #242136; --pr-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .pr-view-page .pr-topbar, .pr-view-page .pr-card, .pr-view-page .pr-stat, .pr-view-page .pr-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .pr-view-page .pr-topbar { padding: 24px 28px; }
        .pr-view-page .pr-eyebrow { color: var(--pr-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .pr-view-page h1, .pr-view-page h5, .pr-view-page .pr-value { color: var(--pr-ink); }
        .pr-view-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .pr-view-page .pr-meta { color: var(--pr-muted); font-size: 13px; }
        .pr-view-page .pr-primary { background: var(--pr-purple); border-color: var(--pr-purple); color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .pr-view-page .pr-primary:hover, .pr-view-page .pr-primary:focus { background: #5f3590; border-color: #5f3590; color: #fff; }
        .pr-view-page .pr-section-title { align-items: center; display: flex; gap: 12px; }
        .pr-view-page .pr-section-icon { align-items: center; background: var(--pr-purple-soft); border-radius: 10px; color: var(--pr-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; }
        .pr-view-page .pr-badge { background: #eeeaf3; border-radius: 999px; color: #5e566d; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; }
        .pr-view-page .pr-status-planned { background: #eeeaf3; color: #5e566d; }
        .pr-view-page .pr-status-in_progress { background: #e3f0ff; color: #1f5fa8; }
        .pr-view-page .pr-status-completed { background: #d4f1df; color: #146c3c; }
        .pr-view-page .pr-status-cancelled { background: #fde4e4; color: #b42318; }
        .pr-view-page .pr-progress { background: #eeeaf3; border-radius: 999px; height: 6px; overflow: hidden; width: 100%; }
        .pr-view-page .pr-progress-bar { background: var(--pr-purple); border-radius: 999px; height: 100%; }
        @media (max-width: 767.98px) { .pr-view-page .pr-topbar, .pr-view-page .pr-card { padding: 20px; } }
        .pr-view-page .pr-card { padding: 28px; }
        .pr-view-page .pr-field { border-bottom: 1px solid #f0edf4; padding: 0 0 18px; }
        .pr-view-page .pr-field-label { color: var(--pr-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .pr-view-page .pr-field-value { color: var(--pr-ink); font-size: 15px; font-weight: 700; }
        .pr-view-page .pr-side-card { padding: 22px; }
        .pr-view-page .pr-amount-row { align-items: center; color: #4f4a5d; display: flex; font-size: 13px; justify-content: space-between; padding: 9px 0; }
        .pr-view-page .pr-amount-row.total { border-top: 1px solid #eeeaf3; color: var(--pr-ink); font-size: 16px; font-weight: 700; margin-top: 6px; padding-top: 14px; }
        .pr-view-page .pr-name { color: var(--pr-ink); font-weight: 700; }
        .pr-view-page .pr-side-icon { align-items: center; background: #fff3d9; border-radius: 10px; color: #966500; display: flex; height: 36px; justify-content: center; width: 36px; }
    </style>
@endsection

@section('content')
    @php
        $planned   = (int) $order->planned_qty;
        $produced  = (int) $order->produced_qty;
        $wastage   = (int) $order->wastage_qty;
        $remaining = max(0, $planned - $produced);
        $pct       = $planned > 0 ? min(100, (int) round($produced / $planned * 100)) : 0;
    @endphp
    <div class="pr-view-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif

        <div class="pr-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="pr-eyebrow mb-2">Production / Order details</div>
                    <div class="d-flex align-items-center flex-wrap gap-2"><h1 class="mb-0">{{ $order->production_no }}</h1><span class="pr-badge pr-status-{{ $order->status }}">{{ $order->status_label }}</span></div>
                    <p class="pr-meta mb-0 mt-2">Review the production plan, quantities and schedule.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('production-orders.index') }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">arrow_back</span>Back to production orders</a>
                    <a href="{{ route('production-orders.materials.index', $order) }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">category</span>Manage materials</a>
                    <a href="{{ route('production-orders.edit', $order) }}" class="btn pr-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Edit order</a>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="pr-card">
                    <div class="pr-section-title mb-4"><div class="pr-section-icon"><span class="material-symbols-rounded">description</span></div><div><h5 class="mb-1">Order overview</h5><p class="pr-meta mb-0">The current details of this production order.</p></div></div>
                    <div class="row g-4">
                        <div class="col-md-6"><div class="pr-field"><div class="pr-field-label mb-2">Production number</div><div class="pr-field-value">{{ $order->production_no }}</div></div></div>
                        <div class="col-md-6"><div class="pr-field"><div class="pr-field-label mb-2">Status</div><div class="pr-field-value"><span class="pr-badge pr-status-{{ $order->status }}">{{ $order->status_label }}</span></div></div></div>
                        <div class="col-md-6"><div class="pr-field"><div class="pr-field-label mb-2">Product variant</div><div class="pr-field-value">{{ $order->productVariant->name ?? ('Variant #' . $order->product_variant_id) }}</div></div></div>
                        <div class="col-md-6"><div class="pr-field"><div class="pr-field-label mb-2">Source warehouse</div><div class="pr-field-value">{{ $order->sourceWarehouse->warehouse_name ?? $order->sourceWarehouse->name ?? '—' }}</div><div class="pr-meta mt-1">Raw material source</div></div></div>
                        <div class="col-md-4"><div class="pr-field"><div class="pr-field-label mb-2">Start date</div><div class="pr-field-value">{{ $order->start_date?->format('d M Y') ?? '—' }}</div></div></div>
                        <div class="col-md-4"><div class="pr-field"><div class="pr-field-label mb-2">Due date</div><div class="pr-field-value">{{ $order->due_date?->format('d M Y') ?? '—' }}</div><div class="pr-meta mt-1">Target completion date</div></div></div>
                        <div class="col-md-4"><div class="pr-field"><div class="pr-field-label mb-2">Completed date</div><div class="pr-field-value">{{ $order->completed_date?->format('d M Y') ?? 'Not completed' }}</div></div></div>
                        <div class="col-12"><div class="pr-field"><div class="pr-field-label mb-2">Remarks</div><div class="pr-field-value">{{ $order->remarks ?: 'No remarks' }}</div></div></div>
                    </div>
                    <div class="border-top mt-4 pt-4 d-flex flex-wrap gap-2">
                        <a href="{{ route('production-orders.edit', $order) }}" class="btn pr-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Update order</a>
                        <a href="{{ route('production-orders.materials.index', $order) }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">category</span>Manage materials</a>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="pr-side-card mb-4">
                    <h5 class="mb-3">Quantity summary</h5>
                    <div class="pr-progress mb-1"><div class="pr-progress-bar" style="width: {{ $pct }}%;"></div></div>
                    <div class="pr-meta mb-2">{{ $pct }}% of planned quantity produced</div>
                    <div class="pr-amount-row"><span>Planned</span><span>{{ number_format($planned) }}</span></div>
                    <div class="pr-amount-row"><span>Produced</span><span>{{ number_format($produced) }}</span></div>
                    <div class="pr-amount-row"><span>Wastage</span><span>{{ number_format($wastage) }}</span></div>
                    <div class="pr-amount-row total"><span>Remaining</span><span>{{ number_format($remaining) }}</span></div>
                </div>
                <div class="pr-side-card">
                    <div class="d-flex gap-3 align-items-start"><div class="pr-side-icon"><span class="material-symbols-rounded">history</span></div><div><h5 class="mb-2">Record history</h5><div class="pr-meta">Created by {{ $order->creator->name ?? '—' }}</div><div class="pr-meta mt-1">Created {{ $order->created_at?->format('M d, Y · h:i A') }}</div><div class="pr-meta mt-1">Updated {{ $order->updated_at?->format('M d, Y · h:i A') }}</div></div></div>
                </div>
            </div>
        </div>
    </div>
@endsection