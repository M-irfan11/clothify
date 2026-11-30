@extends('layout.master')

@section('head')
    <style>
        .pv-page { --pv-purple: #7041a5; --pv-purple-soft: #f0e9f8; --pv-ink: #242136; --pv-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .pv-page .pv-topbar, .pv-page .pv-card, .pv-page .pv-stat, .pv-page .pv-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .pv-page .pv-topbar { padding: 24px 28px; }
        .pv-page .pv-eyebrow { color: var(--pv-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .pv-page h1, .pv-page h5, .pv-page .pv-value { color: var(--pv-ink); }
        .pv-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .pv-page .pv-meta { color: var(--pv-muted); font-size: 13px; }
        .pv-page .pv-primary { box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .pv-page .pv-section-title { align-items: center; display: flex; gap: 12px; }
        .pv-page .pv-section-icon { align-items: center; background: var(--pv-purple-soft); border-radius: 10px; color: var(--pv-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; }
        .pv-page .pv-badge { border-radius: 999px; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; }
        .pv-page .pv-status-active { background: #d4f1df; color: #146c3c; }
        .pv-page .pv-status-inactive { background: #fde4e4; color: #b42318; }
        .pv-page .pv-stat { min-height: 112px; padding: 18px 20px; }
        .pv-page .pv-stat-icon { align-items: center; background: var(--pv-purple-soft); border-radius: 11px; color: var(--pv-purple); display: flex; height: 38px; justify-content: center; width: 38px; }
        .pv-page .pv-label { color: var(--pv-muted); font-size: 11px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
        .pv-page .pv-value { font-size: 22px; font-weight: 700; }
        .pv-page .pv-card { overflow: hidden; }
        .pv-page .pv-card-header { align-items: center; border-bottom: 1px solid #eeeaf3; display: flex; justify-content: space-between; padding: 20px 24px; }
        .pv-page .pv-table-wrap { overflow-x: auto; }
        .pv-page .pv-table { min-width: 900px; }
        .pv-page .pv-table thead th { background: #fbfaff; border-bottom: 1px solid #eeeaf3; color: var(--pv-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; padding: 14px 20px; text-transform: uppercase; white-space: nowrap; }
        .pv-page .pv-table tbody td { border-bottom: 1px solid #f0edf4; color: #4f4a5d; font-size: 13px; padding: 16px 20px; vertical-align: middle; }
        .pv-page .pv-table tbody tr:last-child td { border-bottom: 0; }
        .pv-page .pv-table tbody tr:hover { background: #fcfaff; }
        .pv-page .pv-name { color: var(--pv-ink); font-weight: 700; }
        .pv-page .pv-sub { color: var(--pv-muted); font-size: 11px; }
        .pv-page .pv-action { align-items: center; background: transparent; border: 1px solid #e5e0eb; border-radius: 8px; color: #5e566d; display: inline-flex; height: 31px; justify-content: center; padding: 0 9px; }
        .pv-page .pv-action:hover { background: var(--pv-purple-soft); color: var(--pv-purple); }
        .pv-page .pv-empty { color: var(--pv-muted); padding: 48px 20px !important; }
        @media (max-width: 767.98px) { .pv-page .pv-card-header { align-items: flex-start; flex-direction: column; gap: 14px; } }
        @media (max-width: 767.98px) { .pv-page .pv-topbar, .pv-page .pv-card { padding: 20px; } }
    </style>
@endsection

@section('content')
    <div class="pv-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif

        <div class="pv-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="pv-eyebrow mb-2">Inventory</div>
                    <h1 class="mb-0">Product Variants</h1>
                    <p class="pv-meta mb-0 mt-2">Manage sizes, colors, pricing and reorder levels for every product variant.</p>
                </div>
                <a href="{{ route('product_variants.create') }}" class="btn so-primary mb-0 px-3"><span class="material-symbols-rounded align-middle me-1" style="font-size: 18px;">add</span>Add variant</a>
            </div>
        </div>

        @php
            $variantCount  = $product_variants->total();
            $pageActive    = $product_variants->getCollection()->where('status', 'active')->count();
            $pageInactive  = $product_variants->getCollection()->where('status', 'inactive')->count();
            $pageAvgPrice  = $product_variants->getCollection()->avg('selling_price') ?? 0;
        @endphp

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3"><div class="pv-stat d-flex align-items-center gap-3"><div class="pv-stat-icon"><span class="material-symbols-rounded">category</span></div><div><div class="pv-label">Total variants</div><div class="pv-value">{{ number_format($variantCount) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="pv-stat d-flex align-items-center gap-3"><div class="pv-stat-icon"><span class="material-symbols-rounded">check_circle</span></div><div><div class="pv-label">Active (page)</div><div class="pv-value">{{ number_format($pageActive) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="pv-stat d-flex align-items-center gap-3"><div class="pv-stat-icon"><span class="material-symbols-rounded">block</span></div><div><div class="pv-label">Inactive (page)</div><div class="pv-value">{{ number_format($pageInactive) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="pv-stat d-flex align-items-center gap-3"><div class="pv-stat-icon"><span class="material-symbols-rounded">sell</span></div><div><div class="pv-label">Avg. selling price (page)</div><div class="pv-value">{{ number_format((float) $pageAvgPrice, 2) }}</div></div></div></div>
        </div>

        <div class="pv-card">
            <div class="pv-card-header"><div><h5 class="mb-1">Variant list</h5><p class="pv-meta mb-0">{{ $product_variants->total() }} records found</p></div><div class="pv-meta">Page {{ $product_variants->currentPage() }} of {{ $product_variants->lastPage() }}</div></div>
            <div class="pv-table-wrap">
                <table class="table pv-table align-items-center mb-0">
                    <thead><tr><th>Variant</th><th>Size</th><th>Color</th><th>Cost</th><th>Selling</th><th>Reorder</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                        @forelse ($product_variants as $variant)
                            <tr>
                                <td><a class="pv-name d-block" href="{{ route('product_variants.show', $variant) }}">{{ $variant->sku }}</a><span class="pv-sub">{{ $variant->product->product_name ?? '—' }}</span></td>
                                <td>{{ $variant->size }}</td>
                                <td>{{ $variant->color }}</td>
                                <td>{{ number_format((float) $variant->cost_price, 2) }}</td>
                                <td class="font-weight-bold">{{ number_format((float) $variant->selling_price, 2) }}</td>
                                <td>{{ $variant->reorder_level }}</td>
                                <td><span class="pv-badge pv-status-{{ $variant->status }}">{{ ucfirst($variant->status) }}</span></td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('product_variants.show', $variant) }}" class="pv-action me-1" title="View" aria-label="View variant"><span class="material-symbols-rounded" style="font-size: 17px;">visibility</span></a>
                                    <a href="{{ route('product_variants.edit', $variant) }}" class="pv-action me-1" title="Edit" aria-label="Edit variant"><span class="material-symbols-rounded" style="font-size: 17px;">edit</span></a>
                                    <form action="{{ route('product_variants.destroy', $variant) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button type="submit" class="pv-action" title="Delete" aria-label="Delete variant" onclick="return confirm('Delete this product variant?')"><span class="material-symbols-rounded" style="font-size: 17px;">delete</span></button></form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="pv-empty text-center">No variants found. Add your first product variant to get started.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($product_variants->hasPages())<div class="border-top px-4 py-3">{{ $product_variants->links('pagination::bootstrap-5') }}</div>@endif
        </div>
    </div>
@endsection