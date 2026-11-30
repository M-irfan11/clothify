@extends('layout.master')

@section('head')
    <style>
        .sm-view-page { --sm-purple: #7041a5; --sm-purple-soft: #f0e9f8; --sm-ink: #242136; --sm-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .sm-view-page .sm-topbar, .sm-view-page .sm-card, .sm-view-page .sm-stat, .sm-view-page .sm-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .sm-view-page .sm-topbar { padding: 24px 28px; }
        .sm-view-page .sm-eyebrow { color: var(--sm-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .sm-view-page h1, .sm-view-page h5, .sm-view-page .sm-value { color: var(--sm-ink); }
        .sm-view-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .sm-view-page .sm-meta { color: var(--sm-muted); font-size: 13px; }
        .sm-view-page .sm-primary { background: var(--sm-purple); border-color: var(--sm-purple); color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .sm-view-page .sm-primary:hover { background: #5f3490; border-color: #5f3490; color: #fff; }
        .sm-view-page .sm-section-title { align-items: center; display: flex; gap: 12px; }
        .sm-view-page .sm-section-icon { align-items: center; background: var(--sm-purple-soft); border-radius: 10px; color: var(--sm-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; flex-shrink: 0; }
        .sm-view-page .sm-badge { background: #eeeaf3; border-radius: 999px; color: #5e566d; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; }
        .sm-view-page .sm-dir-in { background: #dff3ea; color: #1b7a4b; }
        .sm-view-page .sm-dir-out { background: #fde4e4; color: #b42318; }
        .sm-view-page .sm-qty-in { color: #1b7a4b; font-weight: 700; }
        .sm-view-page .sm-qty-out { color: #b42318; font-weight: 700; }
        .sm-view-page .sm-card { padding: 28px; }
        .sm-view-page .sm-field { border-bottom: 1px solid #f0edf4; padding: 0 0 18px; }
        .sm-view-page .sm-field-label { color: var(--sm-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .sm-view-page .sm-field-value { color: var(--sm-ink); font-size: 15px; font-weight: 700; }
        .sm-view-page .sm-side-card { padding: 22px; }
        .sm-view-page .sm-amount-row { align-items: center; color: #4f4a5d; display: flex; font-size: 13px; justify-content: space-between; padding: 9px 0; }
        .sm-view-page .sm-amount-row.total { border-top: 1px solid #eeeaf3; color: var(--sm-ink); font-size: 16px; font-weight: 700; margin-top: 6px; padding-top: 14px; }
        .sm-view-page .sm-side-icon { align-items: center; background: #fff3d9; border-radius: 10px; color: #966500; display: flex; height: 36px; justify-content: center; width: 36px; flex-shrink: 0; }
        @media (max-width: 767.98px) { .sm-view-page .sm-topbar, .sm-view-page .sm-card { padding: 20px; } }
    </style>
@endsection

@section('content')
    <div class="sm-view-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif

        <div class="sm-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="sm-eyebrow mb-2">Inventory / Movement details</div>
                    <div class="d-flex align-items-center flex-wrap gap-2"><h1 class="mb-0">Stock Movement #{{ $stockMovement->id }}</h1><span class="sm-badge {{ (float) $stockMovement->quantity < 0 ? 'sm-dir-out' : 'sm-dir-in' }}">{{ $stockMovement->movement_type_label }}</span></div>
                    <p class="sm-meta mb-0 mt-2">Review the item, quantity and reference of this stock movement.</p>
                </div>
                <div class="d-flex flex-wrap gap-2"><a href="{{ route('stock_movements.index') }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">arrow_back</span>Back to stock movements</a><a href="{{ route('stock_movements.edit', $stockMovement) }}" class="btn sm-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Edit movement</a></div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="sm-card">
                    <div class="sm-section-title mb-4"><div class="sm-section-icon"><span class="material-symbols-rounded">description</span></div><div><h5 class="mb-1">Movement overview</h5><p class="sm-meta mb-0">The current details of this stock movement.</p></div></div>
                    <div class="row g-4">
                        <div class="col-md-6"><div class="sm-field"><div class="sm-field-label mb-2">Movement date</div><div class="sm-field-value">{{ $stockMovement->movement_date->format('d M Y, H:i') }}</div></div></div>
                        <div class="col-md-6"><div class="sm-field"><div class="sm-field-label mb-2">Movement type</div><div class="sm-field-value">{{ $stockMovement->movement_type_label }}</div></div></div>
                        <div class="col-md-6"><div class="sm-field"><div class="sm-field-label mb-2">Warehouse</div><div class="sm-field-value">{{ $stockMovement->warehouse->warehouse_name ?? '#'.$stockMovement->warehouse_id }}</div></div></div>
                        <div class="col-md-6">
                            <div class="sm-field">
                                <div class="sm-field-label mb-2">Inventory item</div>
                                @if ($stockMovement->material)
                                    <div class="sm-field-value">{{ $stockMovement->material->material_name }}</div>
                                    <div class="sm-meta mt-1">{{ $stockMovement->material->material_code }}</div>
                                @else
                                    <div class="sm-field-value">{{ $stockMovement->productVariant->sku ?? '#'.$stockMovement->product_variant_id }}</div>
                                    @if ($stockMovement->productVariant)
                                        <div class="sm-meta mt-1">{{ $stockMovement->productVariant->product->product_name ?? 'Product' }} ({{ $stockMovement->productVariant->size }}, {{ $stockMovement->productVariant->color }})</div>
                                    @endif
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6"><div class="sm-field"><div class="sm-field-label mb-2">Signed quantity</div><div class="sm-field-value {{ (float) $stockMovement->quantity < 0 ? 'sm-qty-out' : 'sm-qty-in' }}">{{ $stockMovement->quantity }}</div></div></div>
                        <div class="col-md-6"><div class="sm-field"><div class="sm-field-label mb-2">Unit cost</div><div class="sm-field-value">{{ $stockMovement->unit_cost ?? '—' }}</div></div></div>
                        <div class="col-md-6"><div class="sm-field"><div class="sm-field-label mb-2">Reference</div><div class="sm-field-value">@if ($stockMovement->reference_type){{ $stockMovement->reference_type_label }} #{{ $stockMovement->reference_id }}@else—@endif</div></div></div>
                        <div class="col-md-6"><div class="sm-field"><div class="sm-field-label mb-2">Recorded by</div><div class="sm-field-value">{{ $stockMovement->creator->name ?? '#'.$stockMovement->created_by }}</div></div></div>
                        <div class="col-12"><div class="sm-field"><div class="sm-field-label mb-2">Remarks</div><div class="sm-field-value">{{ $stockMovement->remarks ?? '—' }}</div></div></div>
                    </div>
                    <div class="border-top mt-4 pt-4"><a href="{{ route('stock_movements.edit', $stockMovement) }}" class="btn sm-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Update movement</a></div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="sm-side-card mb-4">
                    <h5 class="mb-3">Quantity summary</h5>
                    <div class="sm-amount-row"><span>Direction</span><span class="sm-badge {{ (float) $stockMovement->quantity < 0 ? 'sm-dir-out' : 'sm-dir-in' }}">{{ (float) $stockMovement->quantity < 0 ? 'Stock out' : 'Stock in' }}</span></div>
                    <div class="sm-amount-row"><span>Unit cost</span><span>{{ $stockMovement->unit_cost !== null ? number_format((float) $stockMovement->unit_cost, 2) : '—' }}</span></div>
                    <div class="sm-amount-row total"><span>Signed quantity</span><span class="{{ (float) $stockMovement->quantity < 0 ? 'sm-qty-out' : 'sm-qty-in' }}">{{ $stockMovement->quantity }}</span></div>
                </div>
                <div class="sm-side-card">
                    <div class="d-flex gap-3 align-items-start"><div class="sm-side-icon"><span class="material-symbols-rounded">history</span></div><div><h5 class="mb-2">Record history</h5><div class="sm-meta">Recorded by {{ $stockMovement->creator->name ?? '#'.$stockMovement->created_by }}</div><div class="sm-meta mt-1">Created {{ optional($stockMovement->created_at)->format('M d, Y · h:i A') ?? '—' }}</div></div></div>
                </div>
            </div>
        </div>
    </div>
@endsection