@extends('layout.master')

@section('head')
    <style>
        .pv-view-page { --pv-purple: #7041a5; --pv-purple-soft: #f0e9f8; --pv-ink: #242136; --pv-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .pv-view-page .pv-topbar, .pv-view-page .pv-card, .pv-view-page .pv-stat, .pv-view-page .pv-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .pv-view-page .pv-topbar { padding: 24px 28px; }
        .pv-view-page .pv-eyebrow { color: var(--pv-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .pv-view-page h1, .pv-view-page h5, .pv-view-page .pv-value { color: var(--pv-ink); }
        .pv-view-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .pv-view-page .pv-meta { color: var(--pv-muted); font-size: 13px; }
        .pv-view-page .pv-primary { box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .pv-view-page .pv-section-title { align-items: center; display: flex; gap: 12px; }
        .pv-view-page .pv-section-icon { align-items: center; background: var(--pv-purple-soft); border-radius: 10px; color: var(--pv-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; }
        .pv-view-page .pv-badge { border-radius: 999px; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; }
        .pv-view-page .pv-status-active { background: #d4f1df; color: #146c3c; }
        .pv-view-page .pv-status-inactive { background: #fde4e4; color: #b42318; }
        .pv-view-page .pv-card { padding: 28px; }
        .pv-view-page .pv-field { border-bottom: 1px solid #f0edf4; padding: 0 0 18px; }
        .pv-view-page .pv-field-label { color: var(--pv-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .pv-view-page .pv-field-value { color: var(--pv-ink); font-size: 15px; font-weight: 700; }
        .pv-view-page .pv-side-card { padding: 22px; }
        .pv-view-page .pv-amount-row { align-items: center; display: flex; justify-content: space-between; padding: 9px 0; font-size: 13px; color: #4f4a5d; }
        .pv-view-page .pv-amount-row.total { border-top: 1px solid #eeeaf3; color: var(--pv-ink); font-size: 16px; font-weight: 700; margin-top: 6px; padding-top: 14px; }
        .pv-view-page .pv-name { color: var(--pv-ink); font-weight: 700; }
        .pv-view-page .pv-side-icon { align-items: center; background: #fff3d9; border-radius: 10px; color: #966500; display: flex; height: 36px; justify-content: center; width: 36px; }
        @media (max-width: 767.98px) { .pv-view-page .pv-topbar, .pv-view-page .pv-card { padding: 20px; } }
    </style>
@endsection

@section('content')
    <div class="pv-view-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif

        <div class="pv-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="pv-eyebrow mb-2">Inventory / Variant details</div>
                    <div class="d-flex align-items-center flex-wrap gap-2"><h1 class="mb-0">{{ $product_variant->sku }}</h1><span class="pv-badge pv-status-{{ $product_variant->status }}">{{ ucfirst($product_variant->status) }}</span></div>
                    <p class="pv-meta mb-0 mt-2">Review the variant, pricing and stock settings.</p>
                </div>
                <div class="d-flex flex-wrap gap-2"><a href="{{ route('product_variants.index') }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">arrow_back</span>Back to variants</a><a href="{{ route('product_variants.edit', $product_variant) }}" class="btn so-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Edit variant</a></div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="pv-card">
                    <div class="pv-section-title mb-4"><div class="pv-section-icon"><span class="material-symbols-rounded">description</span></div><div><h5 class="mb-1">Variant overview</h5><p class="pv-meta mb-0">The current details of this product variant.</p></div></div>
                    <div class="row g-4">
                        <div class="col-md-6"><div class="pv-field"><div class="pv-field-label mb-2">Product</div><div class="pv-field-value">{{ $product_variant->product->product_name ?? '—' }}</div></div></div>
                        <div class="col-md-6"><div class="pv-field"><div class="pv-field-label mb-2">SKU</div><div class="pv-field-value">{{ $product_variant->sku }}</div></div></div>
                        <div class="col-md-6"><div class="pv-field"><div class="pv-field-label mb-2">Size</div><div class="pv-field-value">{{ $product_variant->size }}</div></div></div>
                        <div class="col-md-6"><div class="pv-field"><div class="pv-field-label mb-2">Color</div><div class="pv-field-value">{{ $product_variant->color }}</div></div></div>
                        <div class="col-md-6"><div class="pv-field"><div class="pv-field-label mb-2">Reorder level</div><div class="pv-field-value">{{ $product_variant->reorder_level }}</div><div class="pv-meta mt-1">Minimum stock before reordering</div></div></div>
                        <div class="col-md-6"><div class="pv-field"><div class="pv-field-label mb-2">Status</div><div class="pv-field-value">{{ ucfirst($product_variant->status) }}</div></div></div>
                    </div>
                    <div class="border-top mt-4 pt-4"><a href="{{ route('product_variants.edit', $product_variant) }}" class="btn pv-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Update variant</a></div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="pv-side-card mb-4">
                    <h5 class="mb-3">Price summary</h5>
                    <div class="pv-amount-row"><span>Cost price</span><span>{{ number_format((float) $product_variant->cost_price, 2) }}</span></div>
                    <div class="pv-amount-row"><span>Selling price</span><span>{{ number_format((float) $product_variant->selling_price, 2) }}</span></div>
                    <div class="pv-amount-row total"><span>Margin</span><span>{{ number_format((float) ($product_variant->selling_price - $product_variant->cost_price), 2) }}</span></div>
                </div>
                <div class="pv-side-card">
                    <div class="d-flex gap-3 align-items-start"><div class="pv-side-icon"><span class="material-symbols-rounded">history</span></div><div><h5 class="mb-2">Record history</h5><div class="pv-meta">Created {{ $product_variant->created_at?->format('M d, Y · h:i A') }}</div><div class="pv-meta mt-1">Updated {{ $product_variant->updated_at?->format('M d, Y · h:i A') }}</div></div></div>
                </div>
            </div>
        </div>
    </div>
@endsection