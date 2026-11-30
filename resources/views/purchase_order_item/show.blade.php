@extends('layout.master')

@section('head')
    <style>
        .poi-view-page { --po-purple: #7041a5; --po-purple-soft: #f0e9f8; --po-ink: #242136; --po-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .poi-view-page .po-topbar, .poi-view-page .po-card, .poi-view-page .po-stat, .poi-view-page .po-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .poi-view-page .po-topbar { padding: 24px 28px; }
        .poi-view-page .po-eyebrow { color: var(--po-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .poi-view-page h1, .poi-view-page h5, .poi-view-page .po-value { color: var(--po-ink); }
        .poi-view-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .poi-view-page .po-meta { color: var(--po-muted); font-size: 13px; }
        .poi-view-page .po-primary { background: var(--po-purple); border-color: var(--po-purple); color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .poi-view-page .po-primary:hover { background: #5f3590; border-color: #5f3590; color: #fff; }
        .poi-view-page .po-section-title { align-items: center; display: flex; gap: 12px; }
        .poi-view-page .po-section-icon { align-items: center; background: var(--po-purple-soft); border-radius: 10px; color: var(--po-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; flex-shrink: 0; }
        .poi-view-page .po-badge { background: #eeeaf3; border-radius: 999px; color: #5e566d; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; }
        .poi-view-page .po-badge-success { background: #d4f1df; color: #146c3c; }
        .poi-view-page .po-badge-danger { background: #fde4e4; color: #b42318; }
        .poi-view-page .po-badge-warning { background: #fff3d9; color: #966500; }
        .poi-view-page .po-badge-info { background: #e3f0ff; color: #1f5fa8; }
        .poi-view-page .po-card { padding: 28px; }
        .poi-view-page .po-field { border-bottom: 1px solid #f0edf4; padding: 0 0 18px; }
        .poi-view-page .po-field-label { color: var(--po-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .poi-view-page .po-field-value { color: var(--po-ink); font-size: 15px; font-weight: 700; }
        .poi-view-page .po-name { color: var(--po-ink); font-weight: 700; }
        .poi-view-page .po-side-card { padding: 22px; }
        .poi-view-page .po-amount-row { align-items: center; display: flex; justify-content: space-between; padding: 9px 0; font-size: 13px; color: #4f4a5d; }
        .poi-view-page .po-amount-row.total { border-top: 1px solid #eeeaf3; color: var(--po-ink); font-size: 16px; font-weight: 700; margin-top: 6px; padding-top: 14px; }
        .poi-view-page .po-progress { background: #eeeaf3; border-radius: 999px; height: 8px; margin: 8px 0 6px; overflow: hidden; }
        .poi-view-page .po-progress > span { background: var(--po-purple); display: block; height: 100%; }
        .poi-view-page .po-progress.done > span { background: #1b7a4b; }
        .poi-view-page .po-side-icon { align-items: center; background: #fff3d9; border-radius: 10px; color: #966500; display: flex; height: 36px; justify-content: center; width: 36px; }
        @media (max-width: 767.98px) { .poi-view-page .po-topbar, .poi-view-page .po-card { padding: 20px; } }
    </style>
@endsection

@section('content')
    @php
        $ordered   = (float) $purchaseOrderItem->ordered_qty;
        $received  = (float) $purchaseOrderItem->received_qty;
        $pending   = max($ordered - $received, 0);
        $percent   = $ordered > 0 ? min(100, round($received / $ordered * 100)) : 0;
        $rejected  = (float) $purchaseOrderItem->rejected_qty;
        if ($received <= 0) { $rcvClass = ''; $rcvLabel = 'Not received'; }
        elseif ($pending > 0) { $rcvClass = 'po-badge-warning'; $rcvLabel = 'Partially received'; }
        else { $rcvClass = 'po-badge-success'; $rcvLabel = 'Fully received'; }
    @endphp
    <div class="poi-view-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif

        <div class="po-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="po-eyebrow mb-2">Procurement / Item details</div>
                    <div class="d-flex align-items-center flex-wrap gap-2"><h1 class="mb-0">{{ $purchaseOrderItem->material->material_name ?? 'PO item' }}</h1><span class="po-badge {{ $rcvClass }}">{{ $rcvLabel }}</span>@if ($rejected > 0)<span class="po-badge po-badge-danger">Has rejections</span>@endif</div>
                    <p class="po-meta mb-0 mt-2">Review the ordered, received and QC quantities of this material line.</p>
                </div>
                <div class="d-flex flex-wrap gap-2"><a href="{{ route('purchase_order_items.index') }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">arrow_back</span>Back to PO items</a><a href="{{ route('purchase_order_items.edit', $purchaseOrderItem) }}" class="btn po-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Edit PO item</a></div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="po-card">
                    <div class="po-section-title mb-4"><div class="po-section-icon"><span class="material-symbols-rounded">description</span></div><div><h5 class="mb-1">Item overview</h5><p class="po-meta mb-0">The current details of this purchase order item.</p></div></div>
                    <div class="row g-4">
                        <div class="col-md-6"><div class="po-field"><div class="po-field-label mb-2">Purchase order</div><div class="po-field-value"><a class="po-name" href="{{ route('purchase_orders.show', $purchaseOrderItem->purchase_order_id) }}">{{ $purchaseOrderItem->purchaseOrder->po_no ?? '#'.$purchaseOrderItem->purchase_order_id }}</a></div><div class="po-meta mt-1">{{ $purchaseOrderItem->purchaseOrder->supplier->company_name ?? '' }}</div></div></div>
                        <div class="col-md-6"><div class="po-field"><div class="po-field-label mb-2">Material</div><div class="po-field-value">{{ $purchaseOrderItem->material->material_name ?? '—' }}</div><div class="po-meta mt-1">{{ $purchaseOrderItem->material->material_code ?? '' }}</div></div></div>
                        <div class="col-md-4"><div class="po-field"><div class="po-field-label mb-2">Ordered qty</div><div class="po-field-value">{{ number_format($ordered, 3) }}</div></div></div>
                        <div class="col-md-4"><div class="po-field"><div class="po-field-label mb-2">Received qty</div><div class="po-field-value">{{ number_format($received, 3) }}</div></div></div>
                        <div class="col-md-4"><div class="po-field"><div class="po-field-label mb-2">Pending qty</div><div class="po-field-value">{{ number_format($pending, 3) }}</div><div class="po-meta mt-1">Still to be delivered</div></div></div>
                        <div class="col-md-6"><div class="po-field"><div class="po-field-label mb-2">Accepted qty</div><div class="po-field-value"><span class="po-badge po-badge-success">{{ number_format((float) $purchaseOrderItem->accepted_qty, 3) }}</span></div><div class="po-meta mt-1">QC passed</div></div></div>
                        <div class="col-md-6"><div class="po-field"><div class="po-field-label mb-2">Rejected qty</div><div class="po-field-value"><span class="po-badge {{ $rejected > 0 ? 'po-badge-danger' : '' }}">{{ number_format($rejected, 3) }}</span></div><div class="po-meta mt-1">QC failed</div></div></div>
                    </div>
                    <div class="border-top mt-4 pt-4"><a href="{{ route('purchase_order_items.edit', $purchaseOrderItem) }}" class="btn po-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Update PO item</a></div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="po-side-card mb-4">
                    <h5 class="mb-3">Amount summary</h5>
                    <div class="po-amount-row"><span>Unit price</span><span>{{ number_format((float) $purchaseOrderItem->unit_price, 2) }}</span></div>
                    <div class="po-amount-row"><span>Ordered qty</span><span>× {{ number_format($ordered, 3) }}</span></div>
                    <div class="po-amount-row total"><span>Line total</span><span>{{ number_format((float) $purchaseOrderItem->line_total, 2) }}</span></div>
                </div>
                <div class="po-side-card mb-4">
                    <h5 class="mb-2">Receiving progress</h5>
                    <div class="po-progress {{ $percent >= 100 ? 'done' : '' }}"><span style="width: {{ $percent }}%"></span></div>
                    <div class="po-meta">{{ $percent }}% received · {{ number_format($received, 3) }} of {{ number_format($ordered, 3) }}</div>
                </div>
                <div class="po-side-card">
                    <div class="d-flex gap-3 align-items-start"><div class="po-side-icon"><span class="material-symbols-rounded">history</span></div><div><h5 class="mb-2">Record history</h5><div class="po-meta">Created {{ $purchaseOrderItem->created_at?->format('M d, Y · h:i A') }}</div><div class="po-meta mt-1">Updated {{ $purchaseOrderItem->updated_at?->format('M d, Y · h:i A') }}</div></div></div>
                </div>
            </div>
        </div>
    </div>
@endsection