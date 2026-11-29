@extends('layout.master')

@section('head')
    <style>
        .cust-view-page { --cust-purple: #7041a5; --cust-purple-soft: #f0e9f8; --cust-ink: #242136; --cust-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .cust-view-page .cust-view-topbar, .cust-view-page .cust-view-card, .cust-view-page .cust-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .cust-view-page .cust-view-topbar { padding: 24px 28px; }
        .cust-view-page .cust-eyebrow { color: var(--cust-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .cust-view-page h1, .cust-view-page h5 { color: var(--cust-ink); }
        .cust-view-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .cust-view-page .cust-meta { color: var(--cust-muted); font-size: 13px; }
        .cust-view-page .cust-view-card { padding: 28px; }
        .cust-view-page .cust-section-title { align-items: center; display: flex; gap: 12px; }
        .cust-view-page .cust-section-icon { align-items: center; background: var(--cust-purple-soft); border-radius: 10px; color: var(--cust-purple); display: flex; height: 36px; justify-content: center; width: 36px; }
        .cust-view-page .cust-field { border-bottom: 1px solid #f0edf4; padding: 0 0 18px; }
        .cust-view-page .cust-field-label { color: var(--cust-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .cust-view-page .cust-field-value { color: var(--cust-ink); font-size: 15px; font-weight: 700; }
        .cust-view-page .cust-chip { background: var(--cust-purple-soft); border-radius: 999px; color: var(--cust-purple); display: inline-block; font-size: 12px; font-weight: 700; padding: 6px 11px; }
        .cust-view-page .cust-badge { border-radius: 999px; display: inline-block; font-size: 12px; font-weight: 700; padding: 6px 12px; }
        .cust-view-page .cust-badge-active { background: #e3f6ea; color: #17803d; }
        .cust-view-page .cust-badge-inactive { background: #eeecf2; color: #6b667a; }
        .cust-view-page .cust-side-card { padding: 22px; }
        .cust-view-page .cust-side-icon { align-items: center; background: #fff3d9; border-radius: 10px; color: #966500; display: flex; height: 36px; justify-content: center; width: 36px; }
        .cust-view-page .cust-primary { background: var(--cust-purple); border: 0; color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .cust-view-page .cust-primary:hover { background: #5d318f; color: #fff; }
        @media (max-width: 767.98px) { .cust-view-page .cust-view-topbar, .cust-view-page .cust-view-card { padding: 20px; } }
    </style>
@endsection

@section('content')
    <div class="cust-view-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        <div class="cust-view-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="cust-eyebrow mb-2">CRM / Customer details</div>
                    <div class="d-flex align-items-center flex-wrap gap-2"><h1 class="mb-0">{{ $customer->customer_name }}</h1><span class="cust-badge {{ $customer->status === 'active' ? 'cust-badge-active' : 'cust-badge-inactive' }}">{{ $customer->status_label }}</span></div>
                    <p class="cust-meta mb-0 mt-2">Review the contact, credit and address information for this customer.</p>
                </div>
                <div class="d-flex flex-wrap gap-2"><a href="{{ route('customers.index') }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">arrow_back</span>Back to customers</a><a href="{{ route('customers.edit', $customer) }}" class="btn cust-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Edit customer</a></div>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-xl-8">
                <div class="cust-view-card">
                    <div class="cust-section-title mb-4"><div class="cust-section-icon"><span class="material-symbols-rounded">badge</span></div><div><h5 class="mb-1">Customer overview</h5><p class="cust-meta mb-0">The current configuration for this customer.</p></div></div>
                    <div class="row g-4">
                        <div class="col-md-6"><div class="cust-field"><div class="cust-field-label mb-2">Customer code</div><div class="cust-field-value">{{ $customer->customer_code }}</div><div class="cust-meta mt-1">Unique customer reference</div></div></div>
                        <div class="col-md-6"><div class="cust-field"><div class="cust-field-label mb-2">Customer type</div><div class="cust-chip">{{ $customer->customer_type_label }}</div><div class="cust-meta mt-2">Account classification</div></div></div>
                        <div class="col-md-6"><div class="cust-field"><div class="cust-field-label mb-2">Contact person</div><div class="cust-field-value">{{ $customer->contact_person ?: 'Not provided' }}</div><div class="cust-meta mt-1">Primary account contact</div></div></div>
                        <div class="col-md-6"><div class="cust-field"><div class="cust-field-label mb-2">Phone</div><div class="cust-field-value">{{ $customer->phone }}</div><div class="cust-meta mt-1">Main phone number</div></div></div>
                        <div class="col-md-6"><div class="cust-field"><div class="cust-field-label mb-2">Email</div><div class="cust-field-value">{{ $customer->email ?: 'Not provided' }}</div><div class="cust-meta mt-1">Order and invoice communication</div></div></div>
                        <div class="col-md-6"><div class="cust-field"><div class="cust-field-label mb-2">Buyer reference</div><div class="cust-field-value">{{ $customer->buyer_reference ?: 'Not provided' }}</div><div class="cust-meta mt-1">Reference used on buyer orders</div></div></div>
                        <div class="col-md-6"><div class="cust-field"><div class="cust-field-label mb-2">Credit limit</div><div class="cust-field-value">{{ number_format((float) $customer->credit_limit, 2) }}</div><div class="cust-meta mt-1">Maximum outstanding amount</div></div></div>
                        <div class="col-md-6"><div class="cust-field"><div class="cust-field-label mb-2">Status</div><span class="cust-badge {{ $customer->status === 'active' ? 'cust-badge-active' : 'cust-badge-inactive' }}">{{ $customer->status_label }}</span><div class="cust-meta mt-2">Current account state</div></div></div>
                        <div class="col-12"><div class="cust-field"><div class="cust-field-label mb-2">Address</div><div class="cust-field-value">{{ $customer->address }}</div></div></div>
                    </div>
                    <div class="border-top mt-4 pt-4"><a href="{{ route('customers.edit', $customer) }}" class="btn cust-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Update customer</a></div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="cust-side-card mb-4"><div class="d-flex gap-3 align-items-start"><div class="cust-side-icon"><span class="material-symbols-rounded">history</span></div><div><h5 class="mb-2">Record history</h5><div class="cust-meta">Created {{ $customer->created_at?->format('M d, Y · h:i A') }}</div><div class="cust-meta mt-1">Updated {{ $customer->updated_at?->format('M d, Y · h:i A') }}</div></div></div></div>
                <div class="cust-side-card"><h5 class="mb-2">Need to change this?</h5><p class="cust-meta mb-3">Edit the contact or credit details when the customer's information changes.</p><a href="{{ route('customers.edit', $customer) }}" class="btn btn-outline-dark btn-sm mb-0">Open edit form</a></div>
            </div>
        </div>
    </div>
@endsection