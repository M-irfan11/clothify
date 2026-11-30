@extends('layout.master')

@section('head')
    <style>
        .sm-page { --sm-purple: #7041a5; --sm-purple-soft: #f0e9f8; --sm-ink: #242136; --sm-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .sm-page .sm-topbar, .sm-page .sm-card, .sm-page .sm-stat, .sm-page .sm-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .sm-page .sm-topbar { padding: 24px 28px; }
        .sm-page .sm-eyebrow { color: var(--sm-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .sm-page h1, .sm-page h5, .sm-page .sm-value { color: var(--sm-ink); }
        .sm-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .sm-page .sm-meta { color: var(--sm-muted); font-size: 13px; }
        .sm-page .sm-primary { background: var(--sm-purple); border-color: var(--sm-purple); color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .sm-page .sm-primary:hover { background: #5f3490; border-color: #5f3490; color: #fff; }
        .sm-page .sm-section-title { align-items: center; display: flex; gap: 12px; }
        .sm-page .sm-section-icon { align-items: center; background: var(--sm-purple-soft); border-radius: 10px; color: var(--sm-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; flex-shrink: 0; }
        .sm-page .sm-badge { background: #eeeaf3; border-radius: 999px; color: #5e566d; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; }
        .sm-page .sm-dir-in { background: #dff3ea; color: #1b7a4b; }
        .sm-page .sm-dir-out { background: #fde4e4; color: #b42318; }
        .sm-page .sm-qty-in { color: #1b7a4b; font-weight: 700; }
        .sm-page .sm-qty-out { color: #b42318; font-weight: 700; }
        .sm-page .sm-stat { min-height: 112px; padding: 18px 20px; }
        .sm-page .sm-stat-icon { align-items: center; background: var(--sm-purple-soft); border-radius: 11px; color: var(--sm-purple); display: flex; height: 38px; justify-content: center; width: 38px; }
        .sm-page .sm-label { color: var(--sm-muted); font-size: 11px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
        .sm-page .sm-value { font-size: 22px; font-weight: 700; }
        .sm-page .sm-card { overflow: hidden; }
        .sm-page .sm-card-header { align-items: center; border-bottom: 1px solid #eeeaf3; display: flex; justify-content: space-between; padding: 20px 24px; }
        .sm-page .sm-table-wrap { overflow-x: auto; }
        .sm-page .sm-table { min-width: 860px; }
        .sm-page .sm-table thead th { background: #fbfaff; border-bottom: 1px solid #eeeaf3; color: var(--sm-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; padding: 14px 20px; text-transform: uppercase; white-space: nowrap; }
        .sm-page .sm-table tbody td { border-bottom: 1px solid #f0edf4; color: #4f4a5d; font-size: 13px; padding: 16px 20px; vertical-align: middle; }
        .sm-page .sm-table tbody tr:last-child td { border-bottom: 0; }
        .sm-page .sm-table tbody tr:hover { background: #fcfaff; }
        .sm-page .sm-name { color: var(--sm-ink); font-weight: 700; }
        .sm-page .sm-sub { color: var(--sm-muted); font-size: 11px; }
        .sm-page .sm-action { align-items: center; background: transparent; border: 1px solid #e5e0eb; border-radius: 8px; color: #5e566d; display: inline-flex; height: 31px; justify-content: center; padding: 0 9px; }
        .sm-page .sm-action:hover { background: var(--sm-purple-soft); color: var(--sm-purple); }
        .sm-page .sm-empty { color: var(--sm-muted); padding: 48px 20px !important; }
        @media (max-width: 767.98px) { .sm-page .sm-card-header { align-items: flex-start; flex-direction: column; gap: 14px; } }
        @media (max-width: 767.98px) { .sm-page .sm-topbar, .sm-page .sm-card { padding: 20px; } }
    </style>
@endsection

@section('content')
    <div class="sm-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif

        <div class="sm-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="sm-eyebrow mb-2">Inventory</div>
                    <h1 class="mb-0">Stock Movements</h1>
                    <p class="sm-meta mb-0 mt-2">Review material and product stock movements by warehouse. IN quantities are positive; OUT quantities are negative.</p>
                </div>
                <a href="{{ route('stock_movements.create') }}" class="btn sm-primary mb-0 px-3"><span class="material-symbols-rounded align-middle me-1" style="font-size: 18px;">add</span>Add movement</a>
            </div>
        </div>

        @php
            $movementCount = $stockMovements->total();
            $pageItems     = $stockMovements->getCollection();
            $pageIn        = $pageItems->filter(fn ($m) => (float) $m->quantity > 0)->sum('quantity');
            $pageOut       = $pageItems->filter(fn ($m) => (float) $m->quantity < 0)->sum('quantity');
            $pageNet       = $pageIn + $pageOut;
        @endphp

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3"><div class="sm-stat d-flex align-items-center gap-3"><div class="sm-stat-icon"><span class="material-symbols-rounded">swap_vert</span></div><div><div class="sm-label">Total movements</div><div class="sm-value">{{ number_format($movementCount) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="sm-stat d-flex align-items-center gap-3"><div class="sm-stat-icon"><span class="material-symbols-rounded">south_west</span></div><div><div class="sm-label">Stock in (page)</div><div class="sm-value">{{ number_format((float) $pageIn, 3) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="sm-stat d-flex align-items-center gap-3"><div class="sm-stat-icon"><span class="material-symbols-rounded">north_east</span></div><div><div class="sm-label">Stock out (page)</div><div class="sm-value">{{ number_format((float) $pageOut, 3) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="sm-stat d-flex align-items-center gap-3"><div class="sm-stat-icon"><span class="material-symbols-rounded">balance</span></div><div><div class="sm-label">Net change (page)</div><div class="sm-value">{{ number_format((float) $pageNet, 3) }}</div></div></div></div>
        </div>

        <div class="sm-card">
            <div class="sm-card-header"><div><h5 class="mb-1">Stock movement list</h5><p class="sm-meta mb-0">{{ $stockMovements->total() }} records found</p></div><div class="sm-meta">Page {{ $stockMovements->currentPage() }} of {{ $stockMovements->lastPage() }}</div></div>
            <div class="sm-table-wrap">
                <table class="table sm-table align-items-center mb-0">
                    <thead><tr><th>Date</th><th>Warehouse</th><th>Item</th><th>Movement</th><th>Quantity</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                        @forelse ($stockMovements as $stockMovement)
                            <tr>
                                <td>{{ $stockMovement->movement_date->format('d M Y') }}<span class="sm-sub d-block">{{ $stockMovement->movement_date->format('H:i') }}</span></td>
                                <td>{{ $stockMovement->warehouse->warehouse_name ?? '#'.$stockMovement->warehouse_id }}</td>
                                <td>
                                    <a class="sm-name d-block" href="{{ route('stock_movements.show', $stockMovement) }}">
                                        @if ($stockMovement->material)
                                            {{ $stockMovement->material->material_name }}
                                        @else
                                            {{ $stockMovement->productVariant->sku ?? '#'.$stockMovement->product_variant_id }}
                                        @endif
                                    </a>
                                    <span class="sm-sub">{{ $stockMovement->material ? 'Material' : 'Product variant' }}</span>
                                </td>
                                <td><span class="sm-badge {{ (float) $stockMovement->quantity < 0 ? 'sm-dir-out' : 'sm-dir-in' }}">{{ $stockMovement->movement_type_label }}</span></td>
                                <td class="{{ (float) $stockMovement->quantity < 0 ? 'sm-qty-out' : 'sm-qty-in' }}">{{ $stockMovement->quantity }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('stock_movements.show', $stockMovement) }}" class="sm-action me-1" title="View" aria-label="View stock movement"><span class="material-symbols-rounded" style="font-size: 17px;">visibility</span></a>
                                    <a href="{{ route('stock_movements.edit', $stockMovement) }}" class="sm-action me-1" title="Edit" aria-label="Edit stock movement"><span class="material-symbols-rounded" style="font-size: 17px;">edit</span></a>
                                    <form action="{{ route('stock_movements.destroy', $stockMovement) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button type="submit" class="sm-action" title="Delete" aria-label="Delete stock movement" onclick="return confirm('Delete this stock movement?')"><span class="material-symbols-rounded" style="font-size: 17px;">delete</span></button></form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="sm-empty text-center">No stock movements found. Add your first movement to get started.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($stockMovements->hasPages())<div class="border-top px-4 py-3">{{ $stockMovements->links('pagination::bootstrap-5') }}</div>@endif
        </div>
    </div>
@endsection