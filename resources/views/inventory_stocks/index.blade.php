@extends('layout.master')

@section('head')
    <style>
        .inv-page { --inv-purple: #7041a5; --inv-purple-soft: #f0e9f8; --inv-ink: #242136; --inv-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .inv-page .inv-topbar, .inv-page .inv-card, .inv-page .inv-stat, .inv-page .inv-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .inv-page .inv-topbar { padding: 24px 28px; }
        .inv-page .inv-eyebrow { color: var(--inv-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .inv-page h1, .inv-page h5, .inv-page .inv-value { color: var(--inv-ink); }
        .inv-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .inv-page .inv-meta { color: var(--inv-muted); font-size: 13px; }
        .inv-page .inv-primary { box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .inv-page .inv-section-title { align-items: center; display: flex; gap: 12px; }
        .inv-page .inv-section-icon { align-items: center; background: var(--inv-purple-soft); border-radius: 10px; color: var(--inv-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; }
        .inv-page .inv-badge { border-radius: 999px; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; background: #eeeaf3; color: #5e566d; }
        .inv-page .inv-type-material { background: #f0e9f8; color: #7041a5; }
        .inv-page .inv-type-product { background: #e3f0ff; color: #1f5fa8; }
        .inv-page .inv-stock-in { background: #d4f1df; color: #146c3c; }
        .inv-page .inv-stock-reserved { background: #fff3d9; color: #966500; }
        .inv-page .inv-stock-empty { background: #fde4e4; color: #b42318; }
        @media (max-width: 767.98px) { .inv-page .inv-topbar, .inv-page .inv-card { padding: 20px; } }
        .inv-page .inv-stat { min-height: 112px; padding: 18px 20px; }
        .inv-page .inv-stat-icon { align-items: center; background: var(--inv-purple-soft); border-radius: 11px; color: var(--inv-purple); display: flex; height: 38px; justify-content: center; width: 38px; }
        .inv-page .inv-label { color: var(--inv-muted); font-size: 11px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
        .inv-page .inv-value { font-size: 22px; font-weight: 700; }
        .inv-page .inv-card { overflow: hidden; }
        .inv-page .inv-card-header { align-items: center; border-bottom: 1px solid #eeeaf3; display: flex; justify-content: space-between; padding: 20px 24px; gap: 14px; }
        .inv-page .inv-table-wrap { overflow-x: auto; }
        .inv-page .inv-table { min-width: 980px; }
        .inv-page .inv-table thead th { background: #fbfaff; border-bottom: 1px solid #eeeaf3; color: var(--inv-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; padding: 14px 20px; text-transform: uppercase; white-space: nowrap; }
        .inv-page .inv-table tbody td { border-bottom: 1px solid #f0edf4; color: #4f4a5d; font-size: 13px; padding: 16px 20px; vertical-align: middle; }
        .inv-page .inv-table tbody tr:last-child td { border-bottom: 0; }
        .inv-page .inv-table tbody tr:hover { background: #fcfaff; }
        .inv-page .inv-name { color: var(--inv-ink); font-weight: 700; }
        .inv-page .inv-sub { color: var(--inv-muted); font-size: 11px; }
        .inv-page .inv-action { align-items: center; background: transparent; border: 1px solid #e5e0eb; border-radius: 8px; color: #5e566d; display: inline-flex; height: 31px; justify-content: center; padding: 0 9px; }
        .inv-page .inv-action:hover { background: var(--inv-purple-soft); color: var(--inv-purple); }
        .inv-page .inv-empty { color: var(--inv-muted); padding: 48px 20px !important; }
        .inv-page .inv-filter { border: 1px solid #e2dee9; border-radius: 9px; min-width: 190px; }
        @media (max-width: 767.98px) { .inv-page .inv-card-header { align-items: flex-start; flex-direction: column; } }
    </style>
@endsection

@section('content')
    <div class="inv-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif

        <div class="inv-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="inv-eyebrow mb-2">Inventory</div>
                    <h1 class="mb-0">Inventory Stocks</h1>
                    <p class="inv-meta mb-0 mt-2">Track warehouse-wise stock of raw materials and finished goods, including reserved and available quantity.</p>
                </div>
                <a href="{{ route('inventory_stocks.create') }}" class="btn bg-gradient-dark inv-primary mb-0 px-3"><span class="material-symbols-rounded align-middle me-1" style="font-size: 18px;">add</span>Add stock</a>
            </div>
        </div>

        @php
            $recordCount   = $stocks->total();
            $pageQty       = $stocks->getCollection()->sum(fn ($s) => (float) $s->quantity);
            $pageReserved  = $stocks->getCollection()->sum(fn ($s) => (float) $s->reserved_qty);
            $pageAvailable = $pageQty - $pageReserved;
        @endphp

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3"><div class="inv-stat d-flex align-items-center gap-3"><div class="inv-stat-icon"><span class="material-symbols-rounded">inventory_2</span></div><div><div class="inv-label">Stock records</div><div class="inv-value">{{ number_format($recordCount) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="inv-stat d-flex align-items-center gap-3"><div class="inv-stat-icon"><span class="material-symbols-rounded">warehouse</span></div><div><div class="inv-label">Total qty (page)</div><div class="inv-value">{{ number_format($pageQty, 3) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="inv-stat d-flex align-items-center gap-3"><div class="inv-stat-icon"><span class="material-symbols-rounded">lock</span></div><div><div class="inv-label">Reserved (page)</div><div class="inv-value">{{ number_format($pageReserved, 3) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="inv-stat d-flex align-items-center gap-3"><div class="inv-stat-icon"><span class="material-symbols-rounded">check_circle</span></div><div><div class="inv-label">Available (page)</div><div class="inv-value">{{ number_format($pageAvailable, 3) }}</div></div></div></div>
        </div>

        <div class="inv-card">
            <div class="inv-card-header">
                <div><h5 class="mb-1">Warehouse stock list</h5><p class="inv-meta mb-0">{{ $stocks->total() }} records found &middot; Page {{ $stocks->currentPage() }} of {{ $stocks->lastPage() }}</p></div>
                <form method="GET" action="{{ route('inventory_stocks.index') }}">
                    <select name="warehouse_id" class="form-select form-select-sm inv-filter" onchange="this.form.submit()" aria-label="Filter by warehouse">
                        <option value="">All warehouses</option>
                        @foreach ($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}" @selected((string) request('warehouse_id') === (string) $warehouse->id)>{{ $warehouse->warehouse_name }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
            <div class="inv-table-wrap">
                <table class="table inv-table align-items-center mb-0">
                    <thead><tr><th>#</th><th>Item</th><th>Type</th><th>Warehouse</th><th>Unit</th><th class="text-end">Available</th><th class="text-end">Reserved</th><th class="text-end">Total</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                        @forelse ($stocks as $inventoryStock)
                            @php
                                $itemCode  = $inventoryStock->material?->material_code ?? $inventoryStock->productVariant?->sku ?? '-';
                                $itemName  = $inventoryStock->material?->material_name ?? $inventoryStock->productVariant?->product?->product_name ?? 'Product';
                                $isMaterial = (bool) $inventoryStock->material;
                                $category  = $inventoryStock->material?->category_label ?? ($inventoryStock->productVariant?->product?->category ?? 'Finished Good');
                                $unit      = $inventoryStock->material?->unit ?? 'PCS';
                                $available = (float) $inventoryStock->quantity - (float) $inventoryStock->reserved_qty;
                                $stockState = (float) $inventoryStock->quantity <= 0 ? ['empty', 'Empty'] : ($available <= 0 ? ['reserved', 'Fully reserved'] : ['in', 'In stock']);
                            @endphp
                            <tr>
                                <td>{{ $stocks->firstItem() + $loop->index }}</td>
                                <td><a class="inv-name d-block" href="{{ route('inventory_stocks.show', $inventoryStock) }}">{{ $itemName }}</a><span class="inv-sub">{{ $itemCode }}</span></td>
                                <td><span class="inv-badge {{ $isMaterial ? 'inv-type-material' : 'inv-type-product' }}">{{ \Illuminate\Support\Str::headline($category) }}</span></td>
                                <td>{{ $inventoryStock->warehouse->warehouse_name ?? '#'.$inventoryStock->warehouse_id }}</td>
                                <td class="text-uppercase">{{ $unit }}</td>
                                <td class="text-end font-weight-bold">{{ number_format($available, 3) }}</td>
                                <td class="text-end">{{ number_format((float) $inventoryStock->reserved_qty, 3) }}</td>
                                <td class="text-end">{{ number_format((float) $inventoryStock->quantity, 3) }}</td>
                                <td><span class="inv-badge inv-stock-{{ $stockState[0] }}">{{ $stockState[1] }}</span></td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('inventory_stocks.show', $inventoryStock) }}" class="inv-action me-1" title="View" aria-label="View inventory stock"><span class="material-symbols-rounded" style="font-size: 17px;">visibility</span></a>
                                    <a href="{{ route('inventory_stocks.edit', $inventoryStock) }}" class="inv-action" title="Edit" aria-label="Edit inventory stock"><span class="material-symbols-rounded" style="font-size: 17px;">edit</span></a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="10" class="inv-empty text-center">No inventory stocks found. Add your first stock record to get started.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($stocks->hasPages())<div class="border-top px-4 py-3">{{ $stocks->links('pagination::bootstrap-5') }}</div>@endif
        </div>
    </div>
@endsection