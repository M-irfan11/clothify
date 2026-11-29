@extends('layout.master')

@section('head')
    <style>
        .sup-page { --sup-purple: #7041a5; --sup-purple-soft: #f0e9f8; --sup-ink: #242136; --sup-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .sup-page .sup-topbar, .sup-page .sup-card, .sup-page .sup-stat { border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .sup-page .sup-topbar { background: #fff; padding: 24px 28px; }
        .sup-page .sup-eyebrow { color: var(--sup-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .sup-page h1, .sup-page h5, .sup-page .sup-value { color: var(--sup-ink); }
        .sup-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .sup-page .sup-meta { color: var(--sup-muted); font-size: 13px; }
        .sup-page .sup-status { background: #fff3d9; border-radius: 999px; color: #966500; font-size: 11px; font-weight: 700; padding: 5px 10px; }
        .sup-page .sup-primary { background: var(--sup-purple); border: 0; color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .sup-page .sup-primary:hover { background: #5d318f; color: #fff; }
        .sup-page .sup-stat { background: #fff; min-height: 112px; padding: 18px 20px; }
        .sup-page .sup-stat-icon { align-items: center; background: var(--sup-purple-soft); border-radius: 11px; color: var(--sup-purple); display: flex; height: 38px; justify-content: center; width: 38px; }
        .sup-page .sup-label { color: var(--sup-muted); font-size: 11px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
        .sup-page .sup-value { font-size: 22px; font-weight: 700; }
        .sup-page .sup-card { background: #fff; overflow: hidden; }
        .sup-page .sup-card-header { align-items: center; border-bottom: 1px solid #eeeaf3; display: flex; justify-content: space-between; padding: 20px 24px; }
        .sup-page .sup-table-wrap { overflow-x: auto; }
        .sup-page .sup-table { min-width: 820px; }
        .sup-page .sup-table thead th { background: #fbfaff; border-bottom: 1px solid #eeeaf3; color: var(--sup-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; padding: 14px 20px; text-transform: uppercase; white-space: nowrap; }
        .sup-page .sup-table tbody td { border-bottom: 1px solid #f0edf4; color: #4f4a5d; font-size: 13px; padding: 16px 20px; vertical-align: middle; }
        .sup-page .sup-table tbody tr:last-child td { border-bottom: 0; }
        .sup-page .sup-table tbody tr:hover { background: #fcfaff; }
        .sup-page .supplier-name { color: var(--sup-ink); font-weight: 700; }
        .sup-page .supplier-code { color: var(--sup-muted); font-size: 11px; }
        .sup-page .sup-chip { background: #f4f1f8; border-radius: 7px; color: #5f5870; display: inline-block; font-size: 12px; padding: 6px 10px; }
        .sup-page .sup-badge { border-radius: 999px; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; }
        .sup-page .sup-badge-active { background: #e3f6ea; color: #1b7a43; }
        .sup-page .sup-badge-inactive { background: #f1eff5; color: #6b6679; }
        .sup-page .sup-action { align-items: center; background: transparent; border: 1px solid #e5e0eb; border-radius: 8px; color: #5e566d; display: inline-flex; height: 31px; justify-content: center; padding: 0 9px; }
        .sup-page .sup-action:hover { background: var(--sup-purple-soft); color: var(--sup-purple); }
        .sup-page .sup-empty { color: var(--sup-muted); padding: 48px 20px !important; }
        @media (max-width: 767.98px) { .sup-page .sup-topbar { padding: 20px; } .sup-page .sup-card-header { align-items: flex-start; flex-direction: column; gap: 14px; } }
    </style>
@endsection

@section('content')
    <div class="sup-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif

        <div class="sup-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="sup-eyebrow mb-2">Procurement</div>
                    <div class="d-flex align-items-center flex-wrap gap-2"><h1 class="mb-0">Supplier Library</h1><span class="sup-status">Active workspace</span></div>
                    <p class="sup-meta mb-0 mt-2">Manage supplier contacts, payment terms and lead times in one place.</p>
                </div>
                <a href="{{ route('suppliers.create') }}" class="btn sup-primary mb-0 px-3"><span class="material-symbols-rounded align-middle me-1" style="font-size: 18px;">add</span>Add supplier</a>
            </div>
        </div>

        @php
            $supplierCount = $suppliers->total();
            $activeCount = $suppliers->getCollection()->where('status', 'active')->count();
            $averageLeadTime = $suppliers->getCollection()->avg('lead_time_days');
            $averageRating = $suppliers->getCollection()->whereNotNull('rating')->avg('rating');
        @endphp

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3"><div class="sup-stat d-flex align-items-center gap-3"><div class="sup-stat-icon"><span class="material-symbols-rounded">local_shipping</span></div><div><div class="sup-label">Total suppliers</div><div class="sup-value">{{ number_format($supplierCount) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="sup-stat d-flex align-items-center gap-3"><div class="sup-stat-icon"><span class="material-symbols-rounded">check_circle</span></div><div><div class="sup-label">Active on page</div><div class="sup-value">{{ number_format($activeCount) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="sup-stat d-flex align-items-center gap-3"><div class="sup-stat-icon"><span class="material-symbols-rounded">schedule</span></div><div><div class="sup-label">Avg. lead time</div><div class="sup-value">{{ number_format((float) $averageLeadTime, 1) }} <span class="sup-meta">days</span></div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="sup-stat d-flex align-items-center gap-3"><div class="sup-stat-icon"><span class="material-symbols-rounded">star</span></div><div><div class="sup-label">Avg. rating</div><div class="sup-value">{{ $averageRating !== null ? number_format((float) $averageRating, 2) : '—' }}</div></div></div></div>
        </div>

        <div class="sup-card">
            <div class="sup-card-header"><div><h5 class="mb-1">Supplier directory</h5><p class="sup-meta mb-0">{{ $suppliers->total() }} records in your procurement network</p></div><div class="sup-meta">Page {{ $suppliers->currentPage() }} of {{ $suppliers->lastPage() }}</div></div>
            <div class="sup-table-wrap">
                <table class="table sup-table align-items-center mb-0">
                    <thead><tr><th>Supplier</th><th>Contact</th><th>Type</th><th>Rating</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                        @forelse ($suppliers as $supplier)
                            <tr>
                                <td><a class="supplier-name d-block" href="{{ route('suppliers.show', $supplier) }}">{{ $supplier->company_name }}</a><span class="supplier-code">{{ $supplier->supplier_code }}</span></td>
                                <td><span class="supplier-name d-block">{{ $supplier->contact_person }}</span><span class="supplier-code">{{ $supplier->phone }}</span></td>
                                <td><span class="sup-chip">{{ $supplier->supplier_type_label }}</span></td>
                                <td class="font-weight-bold">{{ $supplier->rating ?? '—' }}</td>
                                <td><span class="sup-badge {{ $supplier->status === 'active' ? 'sup-badge-active' : 'sup-badge-inactive' }}">{{ $supplier->status_label }}</span></td>
                                <td class="text-end text-nowrap"><a href="{{ route('suppliers.show', $supplier) }}" class="sup-action me-1" title="View" aria-label="View supplier"><span class="material-symbols-rounded" style="font-size: 17px;">visibility</span></a><a href="{{ route('suppliers.edit', $supplier) }}" class="sup-action me-1" title="Edit" aria-label="Edit supplier"><span class="material-symbols-rounded" style="font-size: 17px;">edit</span></a><form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button type="submit" class="sup-action" title="Delete" aria-label="Delete supplier" onclick="return confirm('Delete this supplier?')"><span class="material-symbols-rounded" style="font-size: 17px;">delete</span></button></form></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="sup-empty text-center">No suppliers found. Add your first supplier to get started.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($suppliers->hasPages())<div class="border-top px-4 py-3">{{ $suppliers->links('pagination::bootstrap-5') }}</div>@endif
        </div>
    </div>
@endsection