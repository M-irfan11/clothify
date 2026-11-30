@extends('layout.master')

@section('head')
    <style>
        .pom-page { --pom-purple: #7041a5; --pom-purple-soft: #f0e9f8; --pom-ink: #242136; --pom-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .pom-page .pom-topbar, .pom-page .pom-card, .pom-page .pom-stat, .pom-page .pom-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .pom-page .pom-topbar { padding: 24px 28px; }
        .pom-page .pom-eyebrow { color: var(--pom-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .pom-page h1, .pom-page h5, .pom-page .pom-value { color: var(--pom-ink); }
        .pom-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .pom-page .pom-meta { color: var(--pom-muted); font-size: 13px; }
        .pom-page .pom-primary { background: var(--pom-purple); border: 0; color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .pom-page .pom-primary:hover, .pom-page .pom-primary:focus { background: #5f3490; color: #fff; }
        .pom-page .pom-section-title { align-items: center; display: flex; gap: 12px; }
        .pom-page .pom-section-icon { align-items: center; background: var(--pom-purple-soft); border-radius: 10px; color: var(--pom-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; flex-shrink: 0; }
        .pom-page .pom-badge { background: #eeeaf3; border-radius: 999px; color: #5e566d; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; }
        .pom-page .pom-badge-soft { background: var(--pom-purple-soft); color: var(--pom-purple); }
        .pom-page .pom-status-planned { background: #eeeaf3; color: #5e566d; }
        .pom-page .pom-status-in_progress { background: #e3f0ff; color: #1f5fa8; }
        .pom-page .pom-status-completed { background: #d4f1df; color: #146c3c; }
        .pom-page .pom-status-cancelled { background: #fde4e4; color: #b42318; }
        .pom-page .pom-card { overflow: hidden; }
        .pom-page .pom-pad { padding: 28px; }
        .pom-page .pom-card-header { align-items: center; border-bottom: 1px solid #eeeaf3; display: flex; justify-content: space-between; padding: 20px 24px; gap: 12px; }
        .pom-page .pom-stat { min-height: 112px; padding: 18px 20px; }
        .pom-page .pom-stat-icon { align-items: center; background: var(--pom-purple-soft); border-radius: 11px; color: var(--pom-purple); display: flex; height: 38px; justify-content: center; width: 38px; flex-shrink: 0; }
        .pom-page .pom-label { color: var(--pom-muted); font-size: 11px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
        .pom-page .pom-value { font-size: 22px; font-weight: 700; }
        .pom-page .pom-table-wrap { overflow-x: auto; }
        .pom-page .pom-table { min-width: 980px; }
        .pom-page .pom-table thead th { background: #fbfaff; border-bottom: 1px solid #eeeaf3; color: var(--pom-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; padding: 14px 20px; text-transform: uppercase; white-space: nowrap; }
        .pom-page .pom-table tbody td { border-bottom: 1px solid #f0edf4; color: #4f4a5d; font-size: 13px; padding: 16px 20px; vertical-align: middle; }
        .pom-page .pom-table tbody tr:last-child td { border-bottom: 0; }
        .pom-page .pom-table tbody tr:hover { background: #fcfaff; }
        .pom-page .pom-name { color: var(--pom-ink); font-weight: 700; }
        .pom-page .pom-sub { color: var(--pom-muted); font-size: 11px; }
        .pom-page .pom-action { align-items: center; background: transparent; border: 1px solid #e5e0eb; border-radius: 8px; color: #5e566d; display: inline-flex; height: 31px; justify-content: center; padding: 0 9px; }
        .pom-page .pom-action:hover { background: var(--pom-purple-soft); color: var(--pom-purple); }
        .pom-page .pom-empty { color: var(--pom-muted); padding: 48px 20px !important; }
        .pom-page .pom-field { border-bottom: 1px solid #f0edf4; padding: 0 0 18px; }
        .pom-page .pom-field-label { color: var(--pom-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .pom-page .pom-field-value { color: var(--pom-ink); font-size: 15px; font-weight: 700; }
        .pom-page .pom-side-card { padding: 22px; }
        .pom-page .pom-amount-row { align-items: center; color: #4f4a5d; display: flex; font-size: 13px; justify-content: space-between; padding: 9px 0; }
        .pom-page .pom-amount-row.total { border-top: 1px solid #eeeaf3; color: var(--pom-ink); font-size: 16px; font-weight: 700; margin-top: 6px; padding-top: 14px; }
        .pom-page .pom-side-icon { align-items: center; background: #fff3d9; border-radius: 10px; color: #966500; display: flex; height: 36px; justify-content: center; width: 36px; flex-shrink: 0; }
        .pom-page .pom-danger { background: #fff; border: 1px solid #f3c9c9; border-radius: 9px; color: #b42318; }
        .pom-page .pom-danger:hover { background: #fde4e4; color: #b42318; }
        .pom-page .form-label { color: #393349; font-size: 12px; font-weight: 700; margin-bottom: 8px; }
        .pom-page .form-control, .pom-page .form-select { border: 1px solid #e2dee9; border-radius: 9px; color: #3d384b; min-height: 45px; }
        .pom-page .form-control:focus, .pom-page .form-select:focus { border-color: var(--pom-purple); box-shadow: 0 0 0 .2rem rgba(112, 65, 165, .12); }
        .pom-page .field-hint { color: var(--pom-muted); font-size: 11px; margin-top: 7px; }
        @media (max-width: 767.98px) {
            .pom-page .pom-topbar, .pom-page .pom-pad { padding: 20px; }
            .pom-page .pom-card-header { align-items: flex-start; flex-direction: column; gap: 14px; }
        }
    </style>
@endsection

@section('content')
    <div class="pom-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif

        <div class="pom-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="pom-eyebrow mb-2">Production / Material details</div>
                    <div class="d-flex align-items-center flex-wrap gap-2"><h1 class="mb-0">{{ $item->material->material_name }}</h1><span class="pom-badge pom-badge-soft">{{ $item->material->category_label }}</span></div>
                    <p class="pom-meta mb-0 mt-2">Material requirement for {{ $order->production_no }}.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('production-orders.materials.index', $order) }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">arrow_back</span>Back to materials</a>
                    <a href="{{ route('production-orders.materials.edit', [$order, $item]) }}" class="btn pom-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Edit material</a>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="pom-card pom-pad">
                    <div class="pom-section-title mb-4"><div class="pom-section-icon"><span class="material-symbols-rounded">description</span></div><div><h5 class="mb-1">Material overview</h5><p class="pom-meta mb-0">The current details of this material requirement.</p></div></div>
                    <div class="row g-4">
                        <div class="col-md-6"><div class="pom-field"><div class="pom-field-label mb-2">Production order</div><div class="pom-field-value">{{ $order->production_no }}</div><div class="pom-meta mt-1">{{ $order->productVariant?->product?->product_name ?? 'Product' }}</div></div></div>
                        <div class="col-md-6"><div class="pom-field"><div class="pom-field-label mb-2">Material</div><div class="pom-field-value">{{ $item->material->material_name }}</div><div class="pom-meta mt-1">{{ $item->material->material_code }}</div></div></div>
                        <div class="col-md-4"><div class="pom-field"><div class="pom-field-label mb-2">Category</div><div class="pom-field-value">{{ $item->material->category_label }}</div></div></div>
                        <div class="col-md-4"><div class="pom-field"><div class="pom-field-label mb-2">Unit</div><div class="pom-field-value">{{ $item->material->unit_label }}</div></div></div>
                        <div class="col-md-4"><div class="pom-field"><div class="pom-field-label mb-2">Planned quantity</div><div class="pom-field-value">{{ number_format((float) $item->planned_qty, 3) }}</div></div></div>
                        <div class="col-md-3"><div class="pom-field"><div class="pom-field-label mb-2">Issued quantity</div><div class="pom-field-value">{{ number_format((float) $item->issued_qty, 3) }}</div></div></div>
                        <div class="col-md-3"><div class="pom-field"><div class="pom-field-label mb-2">Used quantity</div><div class="pom-field-value">{{ number_format((float) $item->used_qty, 3) }}</div></div></div>
                        <div class="col-md-3"><div class="pom-field"><div class="pom-field-label mb-2">Returned quantity</div><div class="pom-field-value">{{ number_format((float) $item->return_qty, 3) }}</div></div></div>
                        <div class="col-md-3"><div class="pom-field"><div class="pom-field-label mb-2">Wastage quantity</div><div class="pom-field-value">{{ number_format((float) $item->wastage_qty, 3) }}</div></div></div>
                    </div>
                    <div class="border-top mt-4 pt-4 d-flex flex-wrap gap-2">
                        <a href="{{ route('production-orders.materials.edit', [$order, $item]) }}" class="btn pom-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Update material</a>
                        <form action="{{ route('production-orders.materials.destroy', [$order, $item]) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn pom-danger mb-0" onclick="return confirm('Delete this material requirement?')"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">delete</span>Delete material</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="pom-side-card mb-4">
                    <h5 class="mb-3">Quantity summary</h5>
                    <div class="pom-amount-row total"><span>Planned</span><span>{{ number_format((float) $item->planned_qty, 3) }}</span></div>
                    <div class="pom-amount-row"><span>Issued</span><span>{{ number_format((float) $item->issued_qty, 3) }}</span></div>
                    <div class="pom-amount-row"><span>Used</span><span>{{ number_format((float) $item->used_qty, 3) }}</span></div>
                    <div class="pom-amount-row"><span>Returned</span><span>{{ number_format((float) $item->return_qty, 3) }}</span></div>
                    <div class="pom-amount-row"><span>Wastage</span><span class="pom-name">{{ number_format((float) $item->wastage_qty, 3) }}</span></div>
                </div>
                <div class="pom-side-card">
                    <div class="d-flex gap-3 align-items-start"><div class="pom-side-icon"><span class="material-symbols-rounded">history</span></div><div><h5 class="mb-2">Record history</h5><div class="pom-meta">Added {{ $item->created_at?->format('M d, Y · h:i A') }}</div><div class="pom-meta mt-1">Updated {{ $item->updated_at?->format('M d, Y · h:i A') }}</div></div></div>
                </div>
            </div>
        </div>
    </div>
@endsection