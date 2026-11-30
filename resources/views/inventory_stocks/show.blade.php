@extends('layout.master')

@section('head')
    <style>
        .inv-view-page { --inv-purple: #7041a5; --inv-purple-soft: #f0e9f8; --inv-ink: #242136; --inv-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .inv-view-page .inv-topbar, .inv-view-page .inv-card, .inv-view-page .inv-stat, .inv-view-page .inv-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .inv-view-page .inv-topbar { padding: 24px 28px; }
        .inv-view-page .inv-eyebrow { color: var(--inv-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .inv-view-page h1, .inv-view-page h5, .inv-view-page .inv-value { color: var(--inv-ink); }
        .inv-view-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .inv-view-page .inv-meta { color: var(--inv-muted); font-size: 13px; }
        .inv-view-page .inv-primary { box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .inv-view-page .inv-section-title { align-items: center; display: flex; gap: 12px; }
        .inv-view-page .inv-section-icon { align-items: center; background: var(--inv-purple-soft); border-radius: 10px; color: var(--inv-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; }
        .inv-view-page .inv-badge { border-radius: 999px; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; background: #eeeaf3; color: #5e566d; }
        .inv-view-page .inv-type-material { background: #f0e9f8; color: #7041a5; }
        .inv-view-page .inv-type-product { background: #e3f0ff; color: #1f5fa8; }
        .inv-view-page .inv-stock-in { background: #d4f1df; color: #146c3c; }
        .inv-view-page .inv-stock-reserved { background: #fff3d9; color: #966500; }
        .inv-view-page .inv-stock-empty { background: #fde4e4; color: #b42318; }
        @media (max-width: 767.98px) { .inv-view-page .inv-topbar, .inv-view-page .inv-card { padding: 20px; } }
        .inv-view-page .inv-card { padding: 28px; }
        .inv-view-page .inv-field { border-bottom: 1px solid #f0edf4; padding: 0 0 18px; }
        .inv-view-page .inv-field-label { color: var(--inv-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .inv-view-page .inv-field-value { color: var(--inv-ink); font-size: 15px; font-weight: 700; }
        .inv-view-page .inv-side-card { padding: 22px; }
        .inv-view-page .inv-amount-row { align-items: center; display: flex; justify-content: space-between; padding: 9px 0; font-size: 13px; color: #4f4a5d; }
        .inv-view-page .inv-amount-row.total { border-top: 1px solid #eeeaf3; color: var(--inv-ink); font-size: 16px; font-weight: 700; margin-top: 6px; padding-top: 14px; }
        .inv-view-page .inv-side-icon { align-items: center; background: #fff3d9; border-radius: 10px; color: #966500; display: flex; height: 36px; justify-content: center; width: 36px; }
        .inv-view-page .inv-name { color: var(--inv-ink); font-weight: 700; }
    </style>
@endsection

@section('content')
    @php
        $isMaterial = (bool) $inventoryStock->material;
        $itemCode   = $inventoryStock->material?->material_code ?? $inventoryStock->productVariant?->sku ?? '-';
        $itemName   = $inventoryStock->material?->material_name ?? $inventoryStock->productVariant?->product?->product_name ?? 'Product';
        $unit       = $inventoryStock->material?->unit ?? 'PCS';
        $available  = (float) $inventoryStock->quantity - (float) $inventoryStock->reserved_qty;
        $stockState = (float) $inventoryStock->quantity <= 0 ? ['empty', 'Empty'] : ($available <= 0 ? ['reserved', 'Fully reserved'] : ['in', 'In stock']);
    @endphp
    <div class="inv-view-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif

        <div class="inv-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="inv-eyebrow mb-2">Inventory / Stock details</div>
                    <div class="d-flex align-items-center flex-wrap gap-2"><h1 class="mb-0">{{ $itemName }}</h1><span class="inv-badge {{ $isMaterial ? 'inv-type-material' : 'inv-type-product' }}">{{ $isMaterial ? 'Material' : 'Finished good' }}</span><span class="inv-badge inv-stock-{{ $stockState[0] }}">{{ $stockState[1] }}</span></div>
                    <p class="inv-meta mb-0 mt-2">Review the stock position of this item in the warehouse.</p>
                </div>
                <div class="d-flex flex-wrap gap-2"><a href="{{ route('inventory_stocks.index') }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">arrow_back</span>Back to inventory stocks</a><a href="{{ route('inventory_stocks.edit', $inventoryStock) }}" class="btn bg-gradient-dark inv-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Edit stock</a></div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="inv-card">
                    <div class="inv-section-title mb-4"><div class="inv-section-icon"><span class="material-symbols-rounded">description</span></div><div><h5 class="mb-1">Stock overview</h5><p class="inv-meta mb-0">The current details of this inventory stock record.</p></div></div>
                    <div class="row g-4">
                        <div class="col-md-6"><div class="inv-field"><div class="inv-field-label mb-2">Item name</div><div class="inv-field-value">{{ $itemName }}</div>@if ($inventoryStock->productVariant)<div class="inv-meta mt-1">{{ $inventoryStock->productVariant->size }}, {{ $inventoryStock->productVariant->color }}</div>@endif</div></div>
                        <div class="col-md-6"><div class="inv-field"><div class="inv-field-label mb-2">Item code</div><div class="inv-field-value">{{ $itemCode }}</div></div></div>
                        <div class="col-md-6"><div class="inv-field"><div class="inv-field-label mb-2">Warehouse</div><div class="inv-field-value">{{ $inventoryStock->warehouse->warehouse_name ?? '#'.$inventoryStock->warehouse_id }}</div><div class="inv-meta mt-1">Storage location</div></div></div>
                        <div class="col-md-6"><div class="inv-field"><div class="inv-field-label mb-2">Unit</div><div class="inv-field-value text-uppercase">{{ $unit }}</div></div></div>
                        <div class="col-md-4"><div class="inv-field"><div class="inv-field-label mb-2">Total quantity</div><div class="inv-field-value">{{ number_format((float) $inventoryStock->quantity, 3) }}</div></div></div>
                        <div class="col-md-4"><div class="inv-field"><div class="inv-field-label mb-2">Reserved quantity</div><div class="inv-field-value">{{ number_format((float) $inventoryStock->reserved_qty, 3) }}</div></div></div>
                        <div class="col-md-4"><div class="inv-field"><div class="inv-field-label mb-2">Available quantity</div><div class="inv-field-value">{{ number_format($available, 3) }}</div></div></div>
                    </div>
                    <div class="border-top mt-4 pt-4"><a href="{{ route('inventory_stocks.edit', $inventoryStock) }}" class="btn bg-gradient-dark inv-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Update stock</a></div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="inv-side-card mb-4">
                    <h5 class="mb-3">Quantity summary</h5>
                    <div class="inv-amount-row"><span>Total quantity</span><span>{{ number_format((float) $inventoryStock->quantity, 3) }} <small class="text-uppercase">{{ $unit }}</small></span></div>
                    <div class="inv-amount-row"><span>Reserved</span><span>- {{ number_format((float) $inventoryStock->reserved_qty, 3) }}</span></div>
                    <div class="inv-amount-row total"><span>Available</span><span>{{ number_format($available, 3) }}</span></div>
                </div>
                <div class="inv-side-card">
                    <div class="d-flex gap-3 align-items-start"><div class="inv-side-icon"><span class="material-symbols-rounded">history</span></div><div><h5 class="mb-2">Record history</h5><div class="inv-meta">Stock ID #{{ $inventoryStock->id }}</div><div class="inv-meta mt-1">Created {{ $inventoryStock->created_at?->format('M d, Y · h:i A') ?? '—' }}</div><div class="inv-meta mt-1">Updated {{ $inventoryStock->updated_at?->format('M d, Y · h:i A') ?? '—' }}</div></div></div>
                </div>
            </div>
        </div>
    </div>
@endsection