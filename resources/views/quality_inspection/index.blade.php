@extends('layout.master')

@section('head')
    <style>
        .qi-page { --po-purple: #7041a5; --po-purple-soft: #f0e9f8; --po-ink: #242136; --po-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .qi-page .qi-topbar, .qi-page .qi-card, .qi-page .qi-stat, .qi-page .qi-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .qi-page .qi-topbar { padding: 24px 28px; }
        .qi-page .qi-eyebrow { color: var(--po-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .qi-page h1, .qi-page h5, .qi-page .qi-value { color: var(--po-ink); }
        .qi-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .qi-page .qi-meta { color: var(--po-muted); font-size: 13px; }
        .qi-page .qi-primary { background: var(--po-purple); border-color: var(--po-purple); color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .qi-page .qi-primary:hover { background: #5f3590; border-color: #5f3590; color: #fff; }
        .qi-page .qi-section-title { align-items: center; display: flex; gap: 12px; }
        .qi-page .qi-section-icon { align-items: center; background: var(--po-purple-soft); border-radius: 10px; color: var(--po-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; flex-shrink: 0; }
        .qi-page .qi-badge { background: #eeeaf3; border-radius: 999px; color: #5e566d; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; }
        .qi-page .qi-type-incoming_material { background: #e3f0ff; color: #1f5fa8; }
        .qi-page .qi-type-in_process { background: #fff3d9; color: #966500; }
        .qi-page .qi-type-final_product { background: #d4f1df; color: #146c3c; }
        .qi-page .qi-rate-good { background: #d4f1df; color: #146c3c; }
        .qi-page .qi-rate-mid { background: #fff3d9; color: #966500; }
        .qi-page .qi-rate-low { background: #fde4e4; color: #b42318; }
        .qi-page .qi-danger { color: #b42318 !important; }

        .qi-page .qi-stat { min-height: 112px; padding: 18px 20px; }
        .qi-page .qi-stat-icon { align-items: center; background: var(--po-purple-soft); border-radius: 11px; color: var(--po-purple); display: flex; height: 38px; justify-content: center; width: 38px; }
        .qi-page .qi-label { color: var(--po-muted); font-size: 11px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
        .qi-page .qi-value { font-size: 22px; font-weight: 700; }
        .qi-page .qi-card { overflow: hidden; }
        .qi-page .qi-card-header { align-items: center; border-bottom: 1px solid #eeeaf3; display: flex; justify-content: space-between; padding: 20px 24px; }
        .qi-page .qi-table-wrap { overflow-x: auto; }
        .qi-page .qi-table { min-width: 1020px; }
        .qi-page .qi-table thead th { background: #fbfaff; border-bottom: 1px solid #eeeaf3; color: var(--po-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; padding: 14px 20px; text-transform: uppercase; white-space: nowrap; }
        .qi-page .qi-table tbody td { border-bottom: 1px solid #f0edf4; color: #4f4a5d; font-size: 13px; padding: 16px 20px; vertical-align: middle; }
        .qi-page .qi-table tbody tr:last-child td { border-bottom: 0; }
        .qi-page .qi-table tbody tr:hover { background: #fcfaff; }
        .qi-page .qi-name { color: var(--po-ink); font-weight: 700; }
        .qi-page .qi-sub { color: var(--po-muted); font-size: 11px; }
        .qi-page .qi-action { align-items: center; background: transparent; border: 1px solid #e5e0eb; border-radius: 8px; color: #5e566d; display: inline-flex; height: 31px; justify-content: center; padding: 0 9px; }
        .qi-page .qi-action:hover { background: var(--po-purple-soft); color: var(--po-purple); }
        .qi-page .qi-empty { color: var(--po-muted); padding: 48px 20px !important; }
        @media (max-width: 767.98px) { .qi-page .qi-card-header { align-items: flex-start; flex-direction: column; gap: 14px; } .qi-page .qi-topbar { padding: 20px; } }
    </style>
@endsection

@section('content')
@php
    $q = fn ($v) => rtrim(rtrim(number_format((float) $v, 3, '.', ''), '0'), '.');
    $rateClass = fn ($r) => $r >= 95 ? 'good' : ($r >= 80 ? 'mid' : 'low');
@endphp
    <div class="qi-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif

        <div class="qi-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="qi-eyebrow mb-2">Quality Control</div>
                    <h1 class="mb-0">Quality Inspections</h1>
                    <p class="qi-meta mb-0 mt-2">Track incoming material, in-process and final product inspections with pass and reject results in one place.</p>
                </div>
                <a href="{{ route('quality_inspections.create') }}" class="btn qi-primary mb-0 px-3"><span class="material-symbols-rounded align-middle me-1" style="font-size: 18px;">add</span>New inspection</a>
            </div>
        </div>

        @php
            $inspectionCount = $inspections->total();
            $pageInspected   = (float) $inspections->getCollection()->sum('inspected_qty');
            $pagePassed      = (float) $inspections->getCollection()->sum('passed_qty');
            $pageRejected    = (float) $inspections->getCollection()->sum('rejected_qty');
            $pageRate        = $pageInspected > 0 ? ($pagePassed / $pageInspected) * 100 : 0;
        @endphp

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3"><div class="qi-stat d-flex align-items-center gap-3"><div class="qi-stat-icon"><span class="material-symbols-rounded">fact_check</span></div><div><div class="qi-label">Total inspections</div><div class="qi-value">{{ number_format($inspectionCount) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="qi-stat d-flex align-items-center gap-3"><div class="qi-stat-icon"><span class="material-symbols-rounded">search_check</span></div><div><div class="qi-label">Inspected (page)</div><div class="qi-value">{{ $q($pageInspected) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="qi-stat d-flex align-items-center gap-3"><div class="qi-stat-icon"><span class="material-symbols-rounded">verified</span></div><div><div class="qi-label">Pass rate (page)</div><div class="qi-value">{{ number_format($pageRate, 1) }}%</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="qi-stat d-flex align-items-center gap-3"><div class="qi-stat-icon"><span class="material-symbols-rounded">block</span></div><div><div class="qi-label">Rejected (page)</div><div class="qi-value">{{ $q($pageRejected) }}</div></div></div></div>
        </div>

        <div class="qi-card">
            <div class="qi-card-header"><div><h5 class="mb-1">Quality inspection list</h5><p class="qi-meta mb-0">{{ $inspections->total() }} records found</p></div><div class="qi-meta">Page {{ $inspections->currentPage() }} of {{ $inspections->lastPage() }}</div></div>
            <div class="qi-table-wrap">
                <table class="table qi-table align-items-center mb-0">
                    <thead><tr><th>Inspection</th><th>Type</th><th>Item</th><th>Inspected</th><th>Passed / Rejected</th><th>Rework</th><th>Pass rate</th><th>Date</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                        @forelse ($inspections as $inspection)
                            @php
                                $inspectedQty = (float) $inspection->inspected_qty;
                                $rate = $inspectedQty > 0 ? ((float) $inspection->passed_qty / $inspectedQty) * 100 : 0;
                            @endphp
                            <tr>
                                <td><a class="qi-name d-block" href="{{ route('quality_inspections.show', $inspection) }}">{{ $inspection->inspection_no }}</a><span class="qi-sub">By {{ $inspection->inspector->name ?? '—' }}</span></td>
                                <td><span class="qi-badge qi-type-{{ $inspection->inspection_type }}">{{ \App\Models\QualityInspection::TYPES[$inspection->inspection_type] ?? $inspection->inspection_type }}</span></td>
                                <td>
                                    @if ($inspection->material)
                                        <span class="qi-name d-block">{{ $inspection->material->material_name }}</span><span class="qi-sub">{{ $inspection->material->material_code ?? '' }}</span>
                                    @elseif ($inspection->productVariant)
                                        <span class="qi-name d-block">{{ $inspection->productVariant->sku }}</span><span class="qi-sub">{{ $inspection->productVariant->product->product_name ?? '' }}</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="font-weight-bold">{{ $q($inspection->inspected_qty) }}</td>
                                <td>{{ $q($inspection->passed_qty) }}<span class="qi-sub d-block {{ (float) $inspection->rejected_qty > 0 ? 'qi-danger' : '' }}">Rejected {{ $q($inspection->rejected_qty) }}</span></td>
                                <td>{{ $q($inspection->rework_qty) }}</td>
                                <td><span class="qi-badge qi-rate-{{ $rateClass($rate) }}">{{ number_format($rate, 1) }}%</span></td>
                                <td>{{ $inspection->inspection_date?->format('d M Y') }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('quality_inspections.show', $inspection) }}" class="qi-action me-1" title="View" aria-label="View inspection"><span class="material-symbols-rounded" style="font-size: 17px;">visibility</span></a>
                                    <a href="{{ route('quality_inspections.edit', $inspection) }}" class="qi-action me-1" title="Edit" aria-label="Edit inspection"><span class="material-symbols-rounded" style="font-size: 17px;">edit</span></a>
                                    <form action="{{ route('quality_inspections.destroy', $inspection) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button type="submit" class="qi-action" title="Delete" aria-label="Delete inspection" onclick="return confirm('Delete this quality inspection?')"><span class="material-symbols-rounded" style="font-size: 17px;">delete</span></button></form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="qi-empty text-center">No quality inspections found. Create your first inspection to get started.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($inspections->hasPages())<div class="border-top px-4 py-3">{{ $inspections->links('pagination::bootstrap-5') }}</div>@endif
        </div>
    </div>
@endsection