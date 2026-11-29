@extends('layout.master')

@section('head')
    <style>
        .sup-view-page { --sup-purple: #7041a5; --sup-purple-soft: #f0e9f8; --sup-ink: #242136; --sup-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .sup-view-page .sup-view-topbar, .sup-view-page .sup-view-card, .sup-view-page .sup-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .sup-view-page .sup-view-topbar { padding: 24px 28px; }
        .sup-view-page .sup-eyebrow { color: var(--sup-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .sup-view-page h1, .sup-view-page h5 { color: var(--sup-ink); }
        .sup-view-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .sup-view-page .sup-meta { color: var(--sup-muted); font-size: 13px; }
        .sup-view-page .sup-view-card { padding: 28px; }
        .sup-view-page .sup-section-title { align-items: center; display: flex; gap: 12px; }
        .sup-view-page .sup-section-icon { align-items: center; background: var(--sup-purple-soft); border-radius: 10px; color: var(--sup-purple); display: flex; height: 36px; justify-content: center; width: 36px; }
        .sup-view-page .sup-field { border-bottom: 1px solid #f0edf4; padding: 0 0 18px; }
        .sup-view-page .sup-field-label { color: var(--sup-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .sup-view-page .sup-field-value { color: var(--sup-ink); font-size: 15px; font-weight: 700; }
        .sup-view-page .sup-chip { background: var(--sup-purple-soft); border-radius: 999px; color: var(--sup-purple); display: inline-block; font-size: 12px; font-weight: 700; padding: 6px 11px; }
        .sup-view-page .sup-badge { border-radius: 999px; display: inline-block; font-size: 12px; font-weight: 700; padding: 6px 11px; }
        .sup-view-page .sup-badge-active { background: #e3f6ea; color: #1b7a43; }
        .sup-view-page .sup-badge-inactive { background: #f1eff5; color: #6b6679; }
        .sup-view-page .sup-side-card { padding: 22px; }
        .sup-view-page .sup-side-icon { align-items: center; background: #fff3d9; border-radius: 10px; color: #966500; display: flex; height: 36px; justify-content: center; width: 36px; }
        .sup-view-page .sup-primary { background: var(--sup-purple); border: 0; color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .sup-view-page .sup-primary:hover { background: #5d318f; color: #fff; }
        @media (max-width: 767.98px) { .sup-view-page .sup-view-topbar, .sup-view-page .sup-view-card { padding: 20px; } }
    </style>
@endsection

@section('content')
    <div class="sup-view-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        <div class="sup-view-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div><div class="sup-eyebrow mb-2">Procurement / Supplier details</div><h1 class="mb-2">{{ $supplier->company_name }}</h1><p class="sup-meta mb-0">Review the contact information and commercial terms for this supplier.</p></div>
                <div class="d-flex flex-wrap gap-2"><a href="{{ route('suppliers.index') }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">arrow_back</span>Back to library</a><a href="{{ route('suppliers.edit', $supplier) }}" class="btn sup-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Edit supplier</a></div>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-xl-8">
                <div class="sup-view-card mb-4">
                    <div class="sup-section-title mb-4"><div class="sup-section-icon"><span class="material-symbols-rounded">contact_phone</span></div><div><h5 class="mb-1">Contact overview</h5><p class="sup-meta mb-0">Who to reach and where the supplier is located.</p></div></div>
                    <div class="row g-4">
                        <div class="col-md-6"><div class="sup-field"><div class="sup-field-label mb-2">Supplier code</div><div class="sup-field-value">{{ $supplier->supplier_code }}</div></div></div>
                        <div class="col-md-6"><div class="sup-field"><div class="sup-field-label mb-2">Contact person</div><div class="sup-field-value">{{ $supplier->contact_person }}</div></div></div>
                        <div class="col-md-6"><div class="sup-field"><div class="sup-field-label mb-2">Phone</div><div class="sup-field-value">{{ $supplier->phone }}</div></div></div>
                        <div class="col-md-6"><div class="sup-field"><div class="sup-field-label mb-2">Email</div><div class="sup-field-value">{{ $supplier->email ?: 'Not provided' }}</div></div></div>
                        <div class="col-12"><div class="sup-field"><div class="sup-field-label mb-2">Address</div><div class="sup-field-value">{{ $supplier->address }}</div></div></div>
                    </div>
                </div>
                <div class="sup-view-card">
                    <div class="sup-section-title mb-4"><div class="sup-section-icon"><span class="material-symbols-rounded">handshake</span></div><div><h5 class="mb-1">Terms &amp; classification</h5><p class="sup-meta mb-0">Commercial terms and current supplier standing.</p></div></div>
                    <div class="row g-4">
                        <div class="col-md-6"><div class="sup-field"><div class="sup-field-label mb-2">Supplier type</div><div class="sup-chip">{{ $supplier->supplier_type_label }}</div></div></div>
                        <div class="col-md-6"><div class="sup-field"><div class="sup-field-label mb-2">Status</div><span class="sup-badge {{ $supplier->status === 'active' ? 'sup-badge-active' : 'sup-badge-inactive' }}">{{ $supplier->status_label }}</span></div></div>
                        <div class="col-md-4"><div class="sup-field"><div class="sup-field-label mb-2">Payment terms</div><div class="sup-field-value">{{ $supplier->payment_terms_days }} days</div><div class="sup-meta mt-1">Due after invoice date</div></div></div>
                        <div class="col-md-4"><div class="sup-field"><div class="sup-field-label mb-2">Lead time</div><div class="sup-field-value">{{ $supplier->lead_time_days }} days</div><div class="sup-meta mt-1">Order to delivery</div></div></div>
                        <div class="col-md-4"><div class="sup-field"><div class="sup-field-label mb-2">Rating</div><div class="sup-field-value">{{ $supplier->rating ?? 'Not rated' }}</div><div class="sup-meta mt-1">Performance score</div></div></div>
                    </div>
                    <div class="border-top mt-4 pt-4"><a href="{{ route('suppliers.edit', $supplier) }}" class="btn sup-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Update supplier</a></div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="sup-side-card mb-4"><div class="d-flex gap-3 align-items-start"><div class="sup-side-icon"><span class="material-symbols-rounded">history</span></div><div><h5 class="mb-2">Record history</h5><div class="sup-meta">Created {{ $supplier->created_at?->format('M d, Y · h:i A') }}</div><div class="sup-meta mt-1">Updated {{ $supplier->updated_at?->format('M d, Y · h:i A') }}</div></div></div></div>
                <div class="sup-side-card"><h5 class="mb-2">Need to change this?</h5><p class="sup-meta mb-3">Edit contact details, payment terms or lead time when your agreement with the supplier changes.</p><a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-outline-dark btn-sm mb-0">Open edit form</a></div>
            </div>
        </div>
    </div>
@endsection