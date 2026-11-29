@extends('layout.master')

@section('head')
    <style>
        .wh-view-page { --wh-purple: #7041a5; --wh-purple-soft: #f0e9f8; --wh-ink: #242136; --wh-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .wh-view-page .wh-view-topbar, .wh-view-page .wh-view-card, .wh-view-page .wh-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .wh-view-page .wh-view-topbar { padding: 24px 28px; }
        .wh-view-page .wh-eyebrow { color: var(--wh-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .wh-view-page h1, .wh-view-page h5 { color: var(--wh-ink); }
        .wh-view-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .wh-view-page .wh-meta { color: var(--wh-muted); font-size: 13px; }
        .wh-view-page .wh-view-card { padding: 28px; }
        .wh-view-page .wh-section-title { align-items: center; display: flex; gap: 12px; }
        .wh-view-page .wh-section-icon { align-items: center; background: var(--wh-purple-soft); border-radius: 10px; color: var(--wh-purple); display: flex; height: 36px; justify-content: center; width: 36px; }
        .wh-view-page .wh-field { border-bottom: 1px solid #f0edf4; padding: 0 0 18px; }
        .wh-view-page .wh-field-label { color: var(--wh-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .wh-view-page .wh-field-value { color: var(--wh-ink); font-size: 15px; font-weight: 700; }
        .wh-view-page .wh-chip { background: var(--wh-purple-soft); border-radius: 999px; color: var(--wh-purple); display: inline-block; font-size: 12px; font-weight: 700; padding: 6px 11px; }
        .wh-view-page .wh-chip-active { background: #e3f6ea; color: #1b7a43; }
        .wh-view-page .wh-chip-inactive { background: #efedf3; color: #6b6678; }
        .wh-view-page .wh-side-card { padding: 22px; }
        .wh-view-page .wh-side-icon { align-items: center; background: #fff3d9; border-radius: 10px; color: #966500; display: flex; height: 36px; justify-content: center; width: 36px; }
        .wh-view-page .wh-primary { background: var(--wh-purple); border: 0; color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .wh-view-page .wh-primary:hover { background: #5d318f; color: #fff; }
        @media (max-width: 767.98px) { .wh-view-page .wh-view-topbar, .wh-view-page .wh-view-card { padding: 20px; } }
    </style>
@endsection

@section('content')
    <div class="wh-view-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        <div class="wh-view-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div><div class="wh-eyebrow mb-2">Inventory / Warehouse details</div><h1 class="mb-2">{{ $warehouse->warehouse_name }}</h1><p class="wh-meta mb-0">Review the warehouse identity, contact and location details.</p></div>
                <div class="d-flex flex-wrap gap-2"><a href="{{ route('warehouses.index') }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">arrow_back</span>Back to library</a><a href="{{ route('warehouses.edit', $warehouse) }}" class="btn wh-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Edit warehouse</a></div>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-xl-8">
                <div class="wh-view-card">
                    <div class="wh-section-title mb-4"><div class="wh-section-icon"><span class="material-symbols-rounded">warehouse</span></div><div><h5 class="mb-1">Warehouse overview</h5><p class="wh-meta mb-0">The current configuration for this warehouse.</p></div></div>
                    <div class="row g-4">
                        <div class="col-md-6"><div class="wh-field"><div class="wh-field-label mb-2">Warehouse code</div><div class="wh-field-value">{{ $warehouse->warehouse_code }}</div><div class="wh-meta mt-1">Unique identifier</div></div></div>
                        <div class="col-md-6"><div class="wh-field"><div class="wh-field-label mb-2">Warehouse type</div><div class="wh-field-value">{{ $warehouse->warehouse_type_label }}</div><div class="wh-meta mt-1">Intended use</div></div></div>
                        <div class="col-md-6"><div class="wh-field"><div class="wh-field-label mb-2">Status</div><div class="wh-chip {{ $warehouse->status === 'active' ? 'wh-chip-active' : 'wh-chip-inactive' }}">{{ $warehouse->status_label }}</div><div class="wh-meta mt-2">Current operating state</div></div></div>
                        <div class="col-md-6"><div class="wh-field"><div class="wh-field-label mb-2">Phone</div><div class="wh-field-value">{{ $warehouse->phone ?: 'Not provided' }}</div><div class="wh-meta mt-1">Contact number</div></div></div>
                        <div class="col-12"><div class="wh-field"><div class="wh-field-label mb-2">Address</div><div class="wh-field-value">{{ $warehouse->address }}</div></div></div>
                    </div>
                    <div class="border-top mt-4 pt-4"><a href="{{ route('warehouses.edit', $warehouse) }}" class="btn wh-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Update warehouse</a></div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="wh-side-card mb-4"><div class="d-flex gap-3 align-items-start"><div class="wh-side-icon"><span class="material-symbols-rounded">history</span></div><div><h5 class="mb-2">Record history</h5><div class="wh-meta">Created {{ $warehouse->created_at?->format('M d, Y · h:i A') }}</div><div class="wh-meta mt-1">Updated {{ $warehouse->updated_at?->format('M d, Y · h:i A') }}</div></div></div></div>
                <div class="wh-side-card"><h5 class="mb-2">Need to change this?</h5><p class="wh-meta mb-3">Edit the details when the warehouse location, contact or status changes.</p><a href="{{ route('warehouses.edit', $warehouse) }}" class="btn btn-outline-dark btn-sm mb-0">Open edit form</a></div>
            </div>
        </div>
    </div>
@endsection