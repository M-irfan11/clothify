@extends('layout.master')

@section('head')
    <style>
        .wh-form-page { --wh-purple: #7041a5; --wh-purple-soft: #f0e9f8; --wh-ink: #242136; --wh-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .wh-form-page .wh-form-topbar, .wh-form-page .wh-form-card, .wh-form-page .wh-help-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .wh-form-page .wh-form-topbar { padding: 24px 28px; }
        .wh-form-page .wh-eyebrow { color: var(--wh-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .wh-form-page h1, .wh-form-page h5 { color: var(--wh-ink); }
        .wh-form-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .wh-form-page .wh-meta { color: var(--wh-muted); font-size: 13px; }
        .wh-form-page .wh-form-card { padding: 28px; }
        .wh-form-page .wh-section-title { align-items: center; display: flex; gap: 12px; }
        .wh-form-page .wh-section-number { align-items: center; background: var(--wh-purple-soft); border-radius: 10px; color: var(--wh-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; }
        .wh-form-page .form-label { color: #393349; font-size: 12px; font-weight: 700; margin-bottom: 8px; }
        .wh-form-page .form-control, .wh-form-page .form-select { border: 1px solid #e2dee9; border-radius: 9px; color: #3d384b; min-height: 45px; }
        .wh-form-page .form-control:focus, .wh-form-page .form-select:focus { border-color: var(--wh-purple); box-shadow: 0 0 0 .2rem rgba(112, 65, 165, .12); }
        .wh-form-page .field-hint { color: var(--wh-muted); font-size: 11px; margin-top: 7px; }
        .wh-form-page .wh-primary { background: var(--wh-purple); border: 0; color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .wh-form-page .wh-primary:hover { background: #5d318f; color: #fff; }
        .wh-form-page .wh-help-card { padding: 22px; }
        .wh-form-page .wh-help-icon { align-items: center; background: var(--wh-purple-soft); border-radius: 10px; color: var(--wh-purple); display: flex; height: 36px; justify-content: center; width: 36px; }
        @media (max-width: 767.98px) { .wh-form-page .wh-form-topbar, .wh-form-page .wh-form-card { padding: 20px; } }
    </style>
@endsection

@section('content')
    <div class="wh-form-page container-fluid px-3 px-lg-4 py-4">
        <div class="wh-form-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="wh-eyebrow mb-2">Inventory / Edit warehouse</div>
                    <h1 class="mb-2">Edit warehouse</h1>
                    <p class="wh-meta mb-0">Update the details for {{ $warehouse->warehouse_name }}.</p>
                </div>
                <a href="{{ route('warehouses.show', $warehouse) }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">visibility</span>View warehouse</a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="wh-form-card">
                    <form action="{{ route('warehouses.update', $warehouse) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="wh-section-title mb-4"><span class="wh-section-number">01</span><div><h5 class="mb-1">Warehouse details</h5><p class="wh-meta mb-0">Name, code, type and operating status.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="warehouse_name" class="form-label">Warehouse name <span class="text-danger">*</span></label>
                                <input id="warehouse_name" name="warehouse_name" type="text" maxlength="150" value="{{ old('warehouse_name', $warehouse->warehouse_name) }}" class="form-control @error('warehouse_name') is-invalid @enderror" placeholder="e.g. Main Distribution Center" required>
                                <div class="field-hint">The name shown across the system.</div>
                                @error('warehouse_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="warehouse_code" class="form-label">Warehouse code <span class="text-danger">*</span></label>
                                <input id="warehouse_code" name="warehouse_code" type="text" maxlength="20" value="{{ old('warehouse_code', $warehouse->warehouse_code) }}" class="form-control @error('warehouse_code') is-invalid @enderror" placeholder="e.g. WH-001" required>
                                <div class="field-hint">A short unique code, up to 20 characters.</div>
                                @error('warehouse_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="warehouse_type" class="form-label">Warehouse type <span class="text-danger">*</span></label>
                                <select id="warehouse_type" name="warehouse_type" class="form-select @error('warehouse_type') is-invalid @enderror" required>
                                    @foreach (\App\Models\Warehouse::TYPES as $value => $label)
                                        <option value="{{ $value }}" @selected(old('warehouse_type', $warehouse->warehouse_type) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="field-hint">What this warehouse is used for.</div>
                                @error('warehouse_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    @foreach (\App\Models\Warehouse::STATUSES as $value => $label)
                                        <option value="{{ $value }}" @selected(old('status', $warehouse->status) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="field-hint">Inactive warehouses stay on record but are not in use.</div>
                                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4 wh-section-title mb-4"><span class="wh-section-number">02</span><div><h5 class="mb-1">Contact &amp; location</h5><p class="wh-meta mb-0">How to reach and find this warehouse.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone <span class="text-secondary fw-normal">(optional)</span></label>
                                <input id="phone" name="phone" type="tel" maxlength="20" value="{{ old('phone', $warehouse->phone) }}" class="form-control @error('phone') is-invalid @enderror" placeholder="e.g. +880 1XXX-XXXXXX">
                                <div class="field-hint">A contact number for the warehouse.</div>
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                                <textarea id="address" name="address" rows="3" maxlength="255" class="form-control @error('address') is-invalid @enderror" placeholder="Street, area, city" required>{{ old('address', $warehouse->address) }}</textarea>
                                <div class="field-hint">Full physical address, up to 255 characters.</div>
                                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4 d-flex flex-wrap gap-2"><button type="submit" class="btn wh-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">save</span>Save changes</button><a href="{{ route('warehouses.index') }}" class="btn btn-outline-secondary mb-0">Cancel</a></div>
                    </form>
                </div>
            </div>
            <div class="col-xl-4"><div class="wh-help-card"><div class="d-flex gap-3 align-items-start"><div class="wh-help-icon"><span class="material-symbols-rounded">info</span></div><div><h5 class="mb-2">Editing this warehouse</h5><p class="wh-meta mb-0">Changing the code or status may affect how this warehouse appears in other records. Review the details before saving.</p></div></div></div></div>
        </div>
    </div>
@endsection