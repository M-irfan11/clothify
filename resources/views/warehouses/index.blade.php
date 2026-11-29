@extends('layout.master')

@section('head')
    <style>
        .wh-page { --wh-purple: #7041a5; --wh-purple-soft: #f0e9f8; --wh-ink: #242136; --wh-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .wh-page .wh-topbar, .wh-page .wh-card, .wh-page .wh-stat { border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .wh-page .wh-topbar { background: #fff; padding: 24px 28px; }
        .wh-page .wh-eyebrow { color: var(--wh-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .wh-page h1, .wh-page h5, .wh-page .wh-value { color: var(--wh-ink); }
        .wh-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .wh-page .wh-meta { color: var(--wh-muted); font-size: 13px; }
        .wh-page .wh-status { background: #fff3d9; border-radius: 999px; color: #966500; font-size: 11px; font-weight: 700; padding: 5px 10px; }
        .wh-page .wh-primary { background: var(--wh-purple); border: 0; color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .wh-page .wh-primary:hover { background: #5d318f; color: #fff; }
        .wh-page .wh-stat { background: #fff; min-height: 112px; padding: 18px 20px; }
        .wh-page .wh-stat-icon { align-items: center; background: var(--wh-purple-soft); border-radius: 11px; color: var(--wh-purple); display: flex; height: 38px; justify-content: center; width: 38px; }
        .wh-page .wh-label { color: var(--wh-muted); font-size: 11px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
        .wh-page .wh-value { font-size: 22px; font-weight: 700; }
        .wh-page .wh-card { background: #fff; overflow: hidden; }
        .wh-page .wh-card-header { align-items: center; border-bottom: 1px solid #eeeaf3; display: flex; justify-content: space-between; padding: 20px 24px; }
        .wh-page .wh-table-wrap { overflow-x: auto; }
        .wh-page .wh-table { min-width: 760px; }
        .wh-page .wh-table thead th { background: #fbfaff; border-bottom: 1px solid #eeeaf3; color: var(--wh-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; padding: 14px 20px; text-transform: uppercase; white-space: nowrap; }
        .wh-page .wh-table tbody td { border-bottom: 1px solid #f0edf4; color: #4f4a5d; font-size: 13px; padding: 16px 20px; vertical-align: middle; }
        .wh-page .wh-table tbody tr:last-child td { border-bottom: 0; }
        .wh-page .wh-table tbody tr:hover { background: #fcfaff; }
        .wh-page .wh-name { color: var(--wh-ink); font-weight: 700; }
        .wh-page .wh-sub { color: var(--wh-muted); font-size: 11px; }
        .wh-page .wh-chip { background: #f4f1f8; border-radius: 7px; color: #5f5870; display: inline-block; font-size: 12px; padding: 6px 10px; }
        .wh-page .wh-badge { border-radius: 999px; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 11px; }
        .wh-page .wh-badge-active { background: #e3f6ea; color: #1b7a43; }
        .wh-page .wh-badge-inactive { background: #efedf3; color: #6b6678; }
        .wh-page .wh-action { align-items: center; background: transparent; border: 1px solid #e5e0eb; border-radius: 8px; color: #5e566d; display: inline-flex; height: 31px; justify-content: center; padding: 0 9px; }
        .wh-page .wh-action:hover { background: var(--wh-purple-soft); color: var(--wh-purple); }
        .wh-page .wh-empty { color: var(--wh-muted); padding: 48px 20px !important; }
        @media (max-width: 767.98px) { .wh-page .wh-topbar { padding: 20px; } .wh-page .wh-card-header { align-items: flex-start; flex-direction: column; gap: 14px; } }
    </style>
@endsection

@section('content')
    <div class="wh-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif

        <div class="wh-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="wh-eyebrow mb-2">Inventory</div>
                    <div class="d-flex align-items-center flex-wrap gap-2"><h1 class="mb-0">Warehouse Library</h1><span class="wh-status">Active workspace</span></div>
                    <p class="wh-meta mb-0 mt-2">Manage warehouse locations, types and contact details.</p>
                </div>
                <a href="{{ route('warehouses.create') }}" class="btn wh-primary mb-0 px-3"><span class="material-symbols-rounded align-middle me-1" style="font-size: 18px;">add</span>Add warehouse</a>
            </div>
        </div>

        @php
            $warehouseCount = $warehouses->total();
            $activeCount = $warehouses->getCollection()->where('status', 'active')->count();
            $inactiveCount = $warehouses->getCollection()->count() - $activeCount;
            $typeCount = $warehouses->getCollection()->pluck('warehouse_type')->unique()->count();
        @endphp

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3"><div class="wh-stat d-flex align-items-center gap-3"><div class="wh-stat-icon"><span class="material-symbols-rounded">warehouse</span></div><div><div class="wh-label">Total warehouses</div><div class="wh-value">{{ number_format($warehouseCount) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="wh-stat d-flex align-items-center gap-3"><div class="wh-stat-icon"><span class="material-symbols-rounded">check_circle</span></div><div><div class="wh-label">Active on page</div><div class="wh-value">{{ number_format($activeCount) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="wh-stat d-flex align-items-center gap-3"><div class="wh-stat-icon"><span class="material-symbols-rounded">pause_circle</span></div><div><div class="wh-label">Inactive on page</div><div class="wh-value">{{ number_format($inactiveCount) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="wh-stat d-flex align-items-center gap-3"><div class="wh-stat-icon"><span class="material-symbols-rounded">category</span></div><div><div class="wh-label">Types on page</div><div class="wh-value">{{ number_format($typeCount) }}</div></div></div></div>
        </div>

        <div class="wh-card">
            <div class="wh-card-header"><div><h5 class="mb-1">Warehouse list</h5><p class="wh-meta mb-0">{{ $warehouses->total() }} records across your locations</p></div><div class="wh-meta">Page {{ $warehouses->currentPage() }} of {{ $warehouses->lastPage() }}</div></div>
            <div class="wh-table-wrap">
                <table class="table wh-table align-items-center mb-0">
                    <thead><tr><th>Warehouse</th><th>Code</th><th>Type</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                        @forelse ($warehouses as $warehouse)
                            <tr>
                                <td><a class="wh-name d-block" href="{{ route('warehouses.show', $warehouse) }}">{{ $warehouse->warehouse_name }}</a><span class="wh-sub">{{ $warehouse->address }}</span></td>
                                <td><span class="wh-chip">{{ $warehouse->warehouse_code }}</span></td>
                                <td>{{ $warehouse->warehouse_type_label }}</td>
                                <td><span class="wh-badge {{ $warehouse->status === 'active' ? 'wh-badge-active' : 'wh-badge-inactive' }}">{{ $warehouse->status_label }}</span></td>
                                <td class="text-end text-nowrap"><a href="{{ route('warehouses.show', $warehouse) }}" class="wh-action me-1" title="View" aria-label="View warehouse"><span class="material-symbols-rounded" style="font-size: 17px;">visibility</span></a><a href="{{ route('warehouses.edit', $warehouse) }}" class="wh-action me-1" title="Edit" aria-label="Edit warehouse"><span class="material-symbols-rounded" style="font-size: 17px;">edit</span></a><form action="{{ route('warehouses.destroy', $warehouse) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button type="submit" class="wh-action" title="Delete" aria-label="Delete warehouse" onclick="return confirm('Delete this warehouse?')"><span class="material-symbols-rounded" style="font-size: 17px;">delete</span></button></form></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="wh-empty text-center">No warehouses found. Add your first warehouse to get started.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($warehouses->hasPages())<div class="border-top px-4 py-3">{{ $warehouses->links('pagination::bootstrap-5') }}</div>@endif
        </div>
    </div>
@endsection