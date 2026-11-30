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
                    <div class="pom-eyebrow mb-2">Production / Edit material</div>
                    <h1 class="mb-2">Edit {{ $item->material->material_name }}</h1>
                    <p class="pom-meta mb-0">Update the material requirement for {{ $order->production_no }}.</p>
                </div>
                <a href="{{ route('production-orders.materials.show', [$order, $item]) }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">visibility</span>View material</a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="pom-card pom-pad">
                    <form action="{{ route('production-orders.materials.update', [$order, $item]) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="pom-section-title mb-4"><span class="pom-section-icon">01</span><div><h5 class="mb-1">Material requirement</h5><p class="pom-meta mb-0">Which material this production order needs and how much is planned.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="material_id" class="form-label">Material <span class="text-danger">*</span></label>
                                <select id="material_id" name="material_id" class="form-select @error('material_id') is-invalid @enderror" required>
                                    <option value="">Select material</option>
                                    @foreach ($materials as $material)
                                        <option value="{{ $material->id }}" @selected((int) old('material_id', $item->material_id) === (int) $material->id)>
                                            {{ $material->material_name }} ({{ $material->material_code }}) — {{ $material->unit_label }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="field-hint">Choose the raw material required for this order.</div>
                                @error('material_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="planned_qty" class="form-label">Planned quantity <span class="text-danger">*</span></label>
                                <input id="planned_qty" name="planned_qty" type="number" min="0" step="0.001" value="{{ old('planned_qty', $item->planned_qty) }}" class="form-control @error('planned_qty') is-invalid @enderror" placeholder="0.000" required>
                                <div class="field-hint">Quantity required to complete the production order.</div>
                                @error('planned_qty') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4"></div>
                        <div class="pom-section-title mb-4"><span class="pom-section-icon">02</span><div><h5 class="mb-1">Actual usage</h5><p class="pom-meta mb-0">Issued, consumed, returned and wasted quantities.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="issued_qty" class="form-label">Issued quantity</label>
                                <input id="issued_qty" name="issued_qty" type="number" min="0" step="0.001" value="{{ old('issued_qty', $item->issued_qty) }}" class="form-control @error('issued_qty') is-invalid @enderror" placeholder="0.000">
                                <div class="field-hint">Amount issued from the warehouse (optional).</div>
                                @error('issued_qty') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="used_qty" class="form-label">Used quantity</label>
                                <input id="used_qty" name="used_qty" type="number" min="0" step="0.001" value="{{ old('used_qty', $item->used_qty) }}" class="form-control @error('used_qty') is-invalid @enderror" placeholder="0.000">
                                <div class="field-hint">Amount actually consumed in production (optional).</div>
                                @error('used_qty') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="return_qty" class="form-label">Returned quantity</label>
                                <input id="return_qty" name="return_qty" type="number" min="0" step="0.001" value="{{ old('return_qty', $item->return_qty) }}" class="form-control @error('return_qty') is-invalid @enderror" placeholder="0.000">
                                <div class="field-hint">Unused amount sent back to the warehouse (optional).</div>
                                @error('return_qty') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="wastage_qty" class="form-label">Wastage quantity</label>
                                <input id="wastage_qty" name="wastage_qty" type="number" min="0" step="0.001" value="{{ old('wastage_qty', $item->wastage_qty) }}" class="form-control @error('wastage_qty') is-invalid @enderror" placeholder="0.000">
                                <div class="field-hint">Amount lost or scrapped during production (optional).</div>
                                @error('wastage_qty') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4 d-flex flex-wrap gap-2">
                            <button type="submit" class="btn pom-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">check</span>Update material</button>
                            <a href="{{ route('production-orders.materials.index', $order) }}" class="btn btn-outline-secondary mb-0">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="pom-side-card">
                    <div class="d-flex gap-3 align-items-start"><div class="pom-section-icon"><span class="material-symbols-rounded">lightbulb</span></div><div><h5 class="mb-2">Editing tips</h5><p class="pom-meta mb-0">Keep issued, used, returned and wastage quantities up to date so the production order reflects real material consumption.</p></div></div>
                </div>
            </div>
        </div>
    </div>
@endsection