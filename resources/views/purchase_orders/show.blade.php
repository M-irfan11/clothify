@extends('layout.master')

@section('head')
    <style>
        .po-view-page { --po-purple: #7041a5; --po-purple-soft: #f0e9f8; --po-ink: #242136; --po-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .po-view-page .po-topbar, .po-view-page .po-card, .po-view-page .po-stat, .po-view-page .po-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .po-view-page .po-topbar { padding: 24px 28px; }
        .po-view-page .po-eyebrow { color: var(--po-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .po-view-page h1, .po-view-page h5, .po-view-page .po-value { color: var(--po-ink); }
        .po-view-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .po-view-page .po-meta { color: var(--po-muted); font-size: 13px; }
        .po-view-page .po-primary { box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .po-view-page .po-section-title { align-items: center; display: flex; gap: 12px; }
        .po-view-page .po-section-icon { align-items: center; background: var(--po-purple-soft); border-radius: 10px; color: var(--po-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; }
        .po-view-page .po-badge { border-radius: 999px; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; }
        .po-view-page .po-card { padding: 28px; }
        .po-view-page .po-field { border-bottom: 1px solid #f0edf4; padding: 0 0 18px; }
        .po-view-page .po-field-label { color: var(--po-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .po-view-page .po-field-value { color: var(--po-ink); font-size: 15px; font-weight: 700; }
        .po-view-page .po-side-card { padding: 22px; }
        .po-view-page .po-amount-row { align-items: center; display: flex; justify-content: space-between; padding: 9px 0; font-size: 13px; color: #4f4a5d; }
        .po-view-page .po-amount-row.total { border-top: 1px solid #eeeaf3; color: var(--po-ink); font-size: 16px; font-weight: 700; margin-top: 6px; padding-top: 14px; }
        .po-view-page .po-side-icon { align-items: center; background: #fff3d9; border-radius: 10px; color: #966500; display: flex; height: 36px; justify-content: center; width: 36px; }
        @media (max-width: 767.98px) { .po-view-page .po-topbar, .po-view-page .po-card { padding: 20px; } }
        .po-view-page .po-badge { background: #eeeaf3; color: #5e566d; }
        .po-view-page .po-status-draft { background: #eeeaf3; color: #5e566d; }
        .po-view-page .po-status-pending { background: #fff3d9; color: #966500; }
        .po-view-page .po-status-approved { background: #e3f0ff; color: #1f5fa8; }
        .po-view-page .po-status-ordered { background: #f0e9f8; color: #7041a5; }
        .po-view-page .po-status-sent { background: #f0e9f8; color: #7041a5; }
        .po-view-page .po-status-confirmed { background: #e3f0ff; color: #1f5fa8; }
        .po-view-page .po-status-partially_received { background: #e0f5f5; color: #157a7a; }
        .po-view-page .po-status-received { background: #dff3ea; color: #1b7a4b; }
        .po-view-page .po-status-completed { background: #d4f1df; color: #146c3c; }
        .po-view-page .po-status-cancelled { background: #fde4e4; color: #b42318; }
        .po-view-page .po-pay-unpaid { background: #fde4e4; color: #b42318; }
        .po-view-page .po-pay-partial { background: #fff3d9; color: #966500; }
        .po-view-page .po-pay-paid { background: #d4f1df; color: #146c3c; }
    </style>
@endsection

@section('content')
    <div class="po-view-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif

        <div class="po-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="po-eyebrow mb-2">Procurement / Order details</div>
                    <div class="d-flex align-items-center flex-wrap gap-2"><h1 class="mb-0">{{ $purchaseOrder->po_no }}</h1><span class="po-badge po-status-{{ $purchaseOrder->status }}">{{ $purchaseOrder->status_label }}</span><span class="po-badge po-pay-{{ $purchaseOrder->payment_status }}">{{ $purchaseOrder->payment_status_label }}</span></div>
                    <p class="po-meta mb-0 mt-2">Review the supplier order, pricing and payment progress.</p>
                </div>
                <div class="d-flex flex-wrap gap-2"><a href="{{ route('purchase_orders.index') }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">arrow_back</span>Back to purchase orders</a><a href="{{ route('purchase_orders.edit', $purchaseOrder) }}" class="btn po-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Edit order</a></div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="po-card">
                    <div class="po-section-title mb-4"><div class="po-section-icon"><span class="material-symbols-rounded">description</span></div><div><h5 class="mb-1">Order overview</h5><p class="po-meta mb-0">The current details of this purchase order.</p></div></div>
                    <div class="row g-4">
                        <div class="col-md-6"><div class="po-field"><div class="po-field-label mb-2">PO number</div><div class="po-field-value">{{ $purchaseOrder->po_no }}</div></div></div>
                        <div class="col-md-6"><div class="po-field"><div class="po-field-label mb-2">SO number</div><div class="po-field-value">{{ $purchaseOrder->so_no ?? '—' }}</div></div></div>
                        <div class="col-md-6"><div class="po-field"><div class="po-field-label mb-2">Supplier</div><div class="po-field-value">{{ $purchaseOrder->supplier->company_name ?? '—' }}</div><div class="po-meta mt-1">{{ $purchaseOrder->supplier->supplier_code ?? '' }}</div></div></div>
                        <div class="col-md-6"><div class="po-field"><div class="po-field-label mb-2">Receiving warehouse</div><div class="po-field-value">{{ $purchaseOrder->warehouse->warehouse_name ?? $purchaseOrder->warehouse->name ?? '—' }}</div><div class="po-meta mt-1">Raw material destination</div></div></div>
                        <div class="col-md-4"><div class="po-field"><div class="po-field-label mb-2">Order date</div><div class="po-field-value">{{ $purchaseOrder->order_date?->format('d M Y') }}</div></div></div>
                        <div class="col-md-4"><div class="po-field"><div class="po-field-label mb-2">Expected date</div><div class="po-field-value">{{ $purchaseOrder->expected_date?->format('d M Y') }}</div><div class="po-meta mt-1">Requested delivery date</div></div></div>
                        <div class="col-md-4"><div class="po-field"><div class="po-field-label mb-2">Received date</div><div class="po-field-value">{{ $purchaseOrder->received_date?->format('d M Y') ?? '—' }}</div></div></div>
                        <div class="col-12"><div class="po-field"><div class="po-field-label mb-2">Remarks</div><div class="po-field-value">{{ $purchaseOrder->remarks ?? '—' }}</div></div></div>
                    </div>
                    <div class="border-top mt-4 pt-4"><a href="{{ route('purchase_orders.edit', $purchaseOrder) }}" class="btn po-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Update order</a></div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="po-side-card mb-4">
                    <h5 class="mb-3">Amount summary</h5>
                    <div class="po-amount-row"><span>Subtotal</span><span>{{ number_format((float) $purchaseOrder->subtotal, 2) }}</span></div>
                    <div class="po-amount-row"><span>Tax</span><span>+ {{ number_format((float) $purchaseOrder->tax_amount, 2) }}</span></div>
                    <div class="po-amount-row total"><span>Total</span><span>{{ number_format((float) $purchaseOrder->total_amount, 2) }}</span></div>
                    <div class="po-amount-row"><span>Paid</span><span>{{ number_format((float) $purchaseOrder->paid_amount, 2) }}</span></div>
                    <div class="po-amount-row"><span>Balance due</span><span class="po-name">{{ number_format((float) ($purchaseOrder->total_amount - $purchaseOrder->paid_amount), 2) }}</span></div>
                </div>
                <div class="po-side-card">
                    <div class="d-flex gap-3 align-items-start"><div class="po-side-icon"><span class="material-symbols-rounded">history</span></div><div><h5 class="mb-2">Record history</h5><div class="po-meta">Created by {{ $purchaseOrder->creator->name ?? '—' }}</div><div class="po-meta mt-1">Approved by {{ $purchaseOrder->approver->name ?? '—' }}</div><div class="po-meta mt-1">Created {{ $purchaseOrder->created_at?->format('M d, Y · h:i A') }}</div><div class="po-meta mt-1">Updated {{ $purchaseOrder->updated_at?->format('M d, Y · h:i A') }}</div></div></div>
                </div>
            </div>
        </div>
    </div>
@endsection
