@extends('layout.master')

@section('head')
    <style>
        .qi-view-page { --po-purple: #7041a5; --po-purple-soft: #f0e9f8; --po-ink: #242136; --po-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .qi-view-page .qi-topbar, .qi-view-page .qi-card, .qi-view-page .qi-stat, .qi-view-page .qi-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .qi-view-page .qi-topbar { padding: 24px 28px; }
        .qi-view-page .qi-eyebrow { color: var(--po-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .qi-view-page h1, .qi-view-page h5, .qi-view-page .qi-value { color: var(--po-ink); }
        .qi-view-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .qi-view-page .qi-meta { color: var(--po-muted); font-size: 13px; }
        .qi-view-page .qi-primary { background: var(--po-purple); border-color: var(--po-purple); color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .qi-view-page .qi-primary:hover { background: #5f3590; border-color: #5f3590; color: #fff; }
        .qi-view-page .qi-section-title { align-items: center; display: flex; gap: 12px; }
        .qi-view-page .qi-section-icon { align-items: center; background: var(--po-purple-soft); border-radius: 10px; color: var(--po-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; flex-shrink: 0; }
        .qi-view-page .qi-badge { background: #eeeaf3; border-radius: 999px; color: #5e566d; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; }
        .qi-view-page .qi-type-incoming_material { background: #e3f0ff; color: #1f5fa8; }
        .qi-view-page .qi-type-in_process { background: #fff3d9; color: #966500; }
        .qi-view-page .qi-type-final_product { background: #d4f1df; color: #146c3c; }
        .qi-view-page .qi-rate-good { background: #d4f1df; color: #146c3c; }
        .qi-view-page .qi-rate-mid { background: #fff3d9; color: #966500; }
        .qi-view-page .qi-rate-low { background: #fde4e4; color: #b42318; }
        .qi-view-page .qi-danger { color: #b42318 !important; }

        .qi-view-page .qi-card { padding: 28px; }
        .qi-view-page .qi-field { border-bottom: 1px solid #f0edf4; padding: 0 0 18px; }
        .qi-view-page .qi-field-label { color: var(--po-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .qi-view-page .qi-field-value { color: var(--po-ink); font-size: 15px; font-weight: 700; }
        .qi-view-page .qi-side-card { padding: 22px; }
        .qi-view-page .qi-amount-row { align-items: center; display: flex; justify-content: space-between; padding: 9px 0; font-size: 13px; color: #4f4a5d; }
        .qi-view-page .qi-amount-row.total { border-top: 1px solid #eeeaf3; color: var(--po-ink); font-size: 16px; font-weight: 700; margin-top: 6px; padding-top: 14px; }
        .qi-view-page .qi-side-icon { align-items: center; background: #fff3d9; border-radius: 10px; color: #966500; display: flex; height: 36px; justify-content: center; width: 36px; flex-shrink: 0; }
        .qi-view-page .qi-bar { background: #eeeaf3; border-radius: 999px; height: 8px; overflow: hidden; }
        .qi-view-page .qi-bar > span { background: var(--po-purple); display: block; height: 100%; }
        @media (max-width: 767.98px) { .qi-view-page .qi-topbar, .qi-view-page .qi-card { padding: 20px; } }
    </style>
@endsection

@section('content')
@php
    $q = fn ($v) => rtrim(rtrim(number_format((float) $v, 3, '.', ''), '0'), '.');
    $rateClass = fn ($r) => $r >= 95 ? 'good' : ($r >= 80 ? 'mid' : 'low');
@endphp
    @php
        $inspected = (float) $inspection->inspected_qty;
        $passRate  = $inspected > 0 ? ((float) $inspection->passed_qty / $inspected) * 100 : 0;
    @endphp
    <div class="qi-view-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif

        <div class="qi-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="qi-eyebrow mb-2">Quality Control / Inspection details</div>
                    <div class="d-flex align-items-center flex-wrap gap-2"><h1 class="mb-0">{{ $inspection->inspection_no }}</h1><span class="qi-badge qi-type-{{ $inspection->inspection_type }}">{{ \App\Models\QualityInspection::TYPES[$inspection->inspection_type] ?? $inspection->inspection_type }}</span><span class="qi-badge qi-rate-{{ $rateClass($passRate) }}">{{ number_format($passRate, 1) }}% pass</span></div>
                    <p class="qi-meta mb-0 mt-2">Review the inspected item, quantity results and defect notes.</p>
                </div>
                <div class="d-flex flex-wrap gap-2"><a href="{{ route('quality_inspections.index') }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">arrow_back</span>Back to inspections</a><a href="{{ route('quality_inspections.edit', $inspection) }}" class="btn qi-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Edit inspection</a></div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="qi-card">
                    <div class="qi-section-title mb-4"><div class="qi-section-icon"><span class="material-symbols-rounded">fact_check</span></div><div><h5 class="mb-1">Inspection overview</h5><p class="qi-meta mb-0">The current details of this quality inspection.</p></div></div>
                    <div class="row g-4">
                        <div class="col-md-6"><div class="qi-field"><div class="qi-field-label mb-2">Inspection no</div><div class="qi-field-value">{{ $inspection->inspection_no }}</div></div></div>
                        <div class="col-md-6"><div class="qi-field"><div class="qi-field-label mb-2">Inspection date</div><div class="qi-field-value">{{ $inspection->inspection_date?->format('d M Y') }}</div></div></div>

                        @if ($inspection->inspection_type === 'incoming_material')
                            <div class="col-md-6"><div class="qi-field"><div class="qi-field-label mb-2">Purchase order item</div><div class="qi-field-value">@if ($inspection->purchaseOrderItem){{ $inspection->purchaseOrderItem->purchaseOrder->po_no ?? 'PO' }} - {{ $inspection->purchaseOrderItem->material->material_name ?? 'Item #'.$inspection->purchase_order_item_id }}@else — @endif</div><div class="qi-meta mt-1">Incoming raw material</div></div></div>
                            <div class="col-md-6"><div class="qi-field"><div class="qi-field-label mb-2">Material</div><div class="qi-field-value">@if ($inspection->material){{ $inspection->material->material_name }}@else — @endif</div><div class="qi-meta mt-1">{{ $inspection->material->material_code ?? '' }}</div></div></div>
                        @else
                            <div class="col-md-6"><div class="qi-field"><div class="qi-field-label mb-2">Production order</div><div class="qi-field-value">@if ($inspection->productionOrder){{ $inspection->productionOrder->production_no ?? 'PRD #'.$inspection->production_order_id }}@else — @endif</div><div class="qi-meta mt-1">Source production batch</div></div></div>
                            <div class="col-md-6"><div class="qi-field"><div class="qi-field-label mb-2">Product variant</div><div class="qi-field-value">@if ($inspection->productVariant){{ $inspection->productVariant->sku }} - {{ $inspection->productVariant->product->product_name ?? 'Product' }}@else — @endif</div><div class="qi-meta mt-1">@if ($inspection->productVariant){{ $inspection->productVariant->size }}, {{ $inspection->productVariant->color }}@endif</div></div></div>
                        @endif

                        <div class="col-md-3 col-6"><div class="qi-field"><div class="qi-field-label mb-2">Inspected qty</div><div class="qi-field-value">{{ $q($inspection->inspected_qty) }}</div></div></div>
                        <div class="col-md-3 col-6"><div class="qi-field"><div class="qi-field-label mb-2">Passed qty</div><div class="qi-field-value">{{ $q($inspection->passed_qty) }}</div></div></div>
                        <div class="col-md-3 col-6"><div class="qi-field"><div class="qi-field-label mb-2">Rejected qty</div><div class="qi-field-value {{ (float) $inspection->rejected_qty > 0 ? 'qi-danger' : '' }}">{{ $q($inspection->rejected_qty) }}</div></div></div>
                        <div class="col-md-3 col-6"><div class="qi-field"><div class="qi-field-label mb-2">Rework qty</div><div class="qi-field-value">{{ $q($inspection->rework_qty) }}</div></div></div>

                        <div class="col-12"><div class="qi-field"><div class="qi-field-label mb-2">Defect details</div><div class="qi-field-value">{!! nl2br(e($inspection->defect_details)) ?: '—' !!}</div></div></div>
                        <div class="col-12"><div class="qi-field"><div class="qi-field-label mb-2">Remarks</div><div class="qi-field-value">{!! nl2br(e($inspection->remarks)) ?: '—' !!}</div></div></div>
                    </div>
                    <div class="border-top mt-4 pt-4"><a href="{{ route('quality_inspections.edit', $inspection) }}" class="btn qi-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Update inspection</a></div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="qi-side-card mb-4">
                    <h5 class="mb-3">Result summary</h5>
                    <div class="qi-amount-row"><span>Inspected</span><span>{{ $q($inspection->inspected_qty) }}</span></div>
                    <div class="qi-amount-row"><span>Passed</span><span>{{ $q($inspection->passed_qty) }}</span></div>
                    <div class="qi-amount-row"><span>Rejected</span><span class="{{ (float) $inspection->rejected_qty > 0 ? 'qi-danger' : '' }}">{{ $q($inspection->rejected_qty) }}</span></div>
                    <div class="qi-amount-row"><span>Rework</span><span>{{ $q($inspection->rework_qty) }}</span></div>
                    <div class="qi-amount-row total"><span>Pass rate</span><span>{{ number_format($passRate, 1) }}%</span></div>
                    <div class="qi-bar mt-2"><span style="width: {{ min(100, max(0, $passRate)) }}%"></span></div>
                </div>
                <div class="qi-side-card">
                    <div class="d-flex gap-3 align-items-start"><div class="qi-side-icon"><span class="material-symbols-rounded">history</span></div><div><h5 class="mb-2">Record history</h5><div class="qi-meta">Inspected by {{ $inspection->inspector->name ?? '—' }}</div><div class="qi-meta mt-1">Created {{ $inspection->created_at?->format('M d, Y · h:i A') }}</div><div class="qi-meta mt-1">Updated {{ $inspection->updated_at?->format('M d, Y · h:i A') }}</div></div></div>
                </div>
            </div>
        </div>
    </div>
@endsection