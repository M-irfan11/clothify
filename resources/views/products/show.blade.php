@extends('layout.master')

@section('head')
    <style>
        .so-view-page { --so-purple: #7041a5; --so-purple-soft: #f0e9f8; --so-ink: #242136; --so-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .so-view-page .so-topbar, .so-view-page .so-card, .so-view-page .so-stat, .so-view-page .so-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .so-view-page .so-topbar { padding: 24px 28px; }
        .so-view-page .so-eyebrow { color: var(--so-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .so-view-page h1, .so-view-page h5, .so-view-page .so-value { color: var(--so-ink); }
        .so-view-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .so-view-page .so-meta { color: var(--so-muted); font-size: 13px; }
        .so-view-page .so-primary { box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .so-view-page .so-section-title { align-items: center; display: flex; gap: 12px; }
        .so-view-page .so-section-icon { align-items: center; background: var(--so-purple-soft); border-radius: 10px; color: var(--so-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; }
        .so-view-page .so-badge { border-radius: 999px; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; }
        .so-view-page .so-status-active { background: #d4f1df; color: #146c3c; }
        .so-view-page .so-status-inactive { background: #fde4e4; color: #b42318; }
        .so-view-page .so-card { padding: 28px; }
        .so-view-page .so-field { border-bottom: 1px solid #f0edf4; padding: 0 0 18px; }
        .so-view-page .so-field-label { color: var(--so-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .so-view-page .so-field-value { color: var(--so-ink); font-size: 15px; font-weight: 700; }
        .so-view-page .so-side-card { padding: 22px; }
        .so-view-page .so-side-icon { align-items: center; background: #fff3d9; border-radius: 10px; color: #966500; display: flex; height: 36px; justify-content: center; width: 36px; }
        @media (max-width: 767.98px) { .so-view-page .so-topbar, .so-view-page .so-card { padding: 20px; } }
    </style>
@endsection

@section('content')
    <div class="so-view-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif

        <div class="so-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="so-eyebrow mb-2">Catalog / Product details</div>
                    <div class="d-flex align-items-center flex-wrap gap-2"><h1 class="mb-0">{{ $product->product_name }}</h1><span class="so-badge so-status-{{ $product->status }}">{{ \App\Models\Product::STATUSES[$product->status] ?? ucfirst($product->status) }}</span><span class="so-badge {{ $product->is_published ? 'so-status-active' : 'so-status-inactive' }}">{{ $product->is_published ? 'Published' : 'Draft' }}</span></div>
                    <p class="so-meta mb-0 mt-2">Review product details, public visibility, images and minimum order quantity.</p>
                </div>
                <div class="d-flex flex-wrap gap-2"><a href="{{ route('products.index') }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">arrow_back</span>Back to products</a><a href="{{ route('products.edit', $product) }}" class="btn so-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Edit product</a></div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="so-card">
                    <div class="so-section-title mb-4"><div class="so-section-icon"><span class="material-symbols-rounded">inventory_2</span></div><div><h5 class="mb-1">Product overview</h5><p class="so-meta mb-0">The current details of this product.</p></div></div>
                    <div class="row g-4">
                        <div class="col-md-6"><div class="so-field"><div class="so-field-label mb-2">Product code</div><div class="so-field-value">{{ $product->product_code }}</div></div></div>
                        <div class="col-md-6"><div class="so-field"><div class="so-field-label mb-2">Product name</div><div class="so-field-value">{{ $product->product_name }}</div></div></div>
                        <div class="col-md-6"><div class="so-field"><div class="so-field-label mb-2">Category</div><div class="so-field-value">{{ \App\Models\Product::CATEGORIES[$product->category] ?? $product->category }}</div></div></div>
                        <div class="col-md-6"><div class="so-field"><div class="so-field-label mb-2">Febric type</div><div class="so-field-value">{{ \App\Models\Product::FEBRIC_TYPES[$product->febric_type] ?? $product->febric_type }}</div></div></div>
                        <div class="col-md-6"><div class="so-field"><div class="so-field-label mb-2">Status</div><div class="so-field-value">{{ \App\Models\Product::STATUSES[$product->status] ?? $product->status }}</div></div></div>
                        <div class="col-md-6"><div class="so-field"><div class="so-field-label mb-2">Minimum order quantity</div><div class="so-field-value">{{ number_format($product->moq) }}</div></div></div>
                        <div class="col-md-6"><div class="so-field"><div class="so-field-label mb-2">Featured</div><div class="so-field-value">{{ $product->is_featured ? 'Yes' : 'No' }}</div></div></div>
                        <div class="col-12"><div class="so-field"><div class="so-field-label mb-2">Description</div><div class="so-field-value">{{ $product->description ?: '—' }}</div></div></div>
                    </div>
                    @if ($product->images->isNotEmpty())
                        <div class="border-top mt-4 pt-4">
                            <h5 class="mb-3">Product images</h5>
                            <div class="row g-3">
                                @foreach ($product->images as $image)
                                    <div class="col-sm-6 col-lg-4">
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image->image_path) }}" alt="{{ $image->alt_text ?: $product->product_name }}" class="img-fluid rounded-3 w-100" loading="lazy" style="height: 180px; object-fit: cover;">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    <div class="border-top mt-4 pt-4"><a href="{{ route('products.edit', $product) }}" class="btn so-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Update product</a></div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="so-side-card">
                    <div class="d-flex gap-3 align-items-start"><div class="so-side-icon"><span class="material-symbols-rounded">history</span></div><div><h5 class="mb-2">Record history</h5><div class="so-meta">Created {{ $product->created_at?->format('M d, Y · h:i A') }}</div><div class="so-meta mt-1">Updated {{ $product->updated_at?->format('M d, Y · h:i A') }}</div></div></div>
                </div>
            </div>
        </div>
    </div>
@endsection