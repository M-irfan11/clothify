@extends('layout.master')

@section('head')
    <style>
        .pr-form-page { --pr-purple: #7041a5; --pr-purple-soft: #f0e9f8; --pr-ink: #242136; --pr-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .pr-form-page .pr-topbar, .pr-form-page .pr-card, .pr-form-page .pr-stat, .pr-form-page .pr-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .pr-form-page .pr-topbar { padding: 24px 28px; }
        .pr-form-page .pr-eyebrow { color: var(--pr-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .pr-form-page h1, .pr-form-page h5, .pr-form-page .pr-value { color: var(--pr-ink); }
        .pr-form-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .pr-form-page .pr-meta { color: var(--pr-muted); font-size: 13px; }
        .pr-form-page .pr-primary { background: var(--pr-purple); border-color: var(--pr-purple); color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .pr-form-page .pr-primary:hover, .pr-form-page .pr-primary:focus { background: #5f3590; border-color: #5f3590; color: #fff; }
        .pr-form-page .pr-section-title { align-items: center; display: flex; gap: 12px; }
        .pr-form-page .pr-section-icon { align-items: center; background: var(--pr-purple-soft); border-radius: 10px; color: var(--pr-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; }
        .pr-form-page .pr-badge { background: #eeeaf3; border-radius: 999px; color: #5e566d; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; }
        .pr-form-page .pr-status-planned { background: #eeeaf3; color: #5e566d; }
        .pr-form-page .pr-status-in_progress { background: #e3f0ff; color: #1f5fa8; }
        .pr-form-page .pr-status-completed { background: #d4f1df; color: #146c3c; }
        .pr-form-page .pr-status-cancelled { background: #fde4e4; color: #b42318; }
        .pr-form-page .pr-progress { background: #eeeaf3; border-radius: 999px; height: 6px; overflow: hidden; width: 100%; }
        .pr-form-page .pr-progress-bar { background: var(--pr-purple); border-radius: 999px; height: 100%; }
        @media (max-width: 767.98px) { .pr-form-page .pr-topbar, .pr-form-page .pr-card { padding: 20px; } }
        .pr-form-page .pr-card { padding: 28px; }
        .pr-form-page .form-label { color: #393349; font-size: 12px; font-weight: 700; margin-bottom: 8px; }
        .pr-form-page .form-control, .pr-form-page .form-select { border: 1px solid #e2dee9; border-radius: 9px; color: #3d384b; min-height: 45px; }
        .pr-form-page textarea.form-control { min-height: 90px; }
        .pr-form-page .form-control:focus, .pr-form-page .form-select:focus { border-color: var(--pr-purple); box-shadow: 0 0 0 .2rem rgba(112, 65, 165, .12); }
        .pr-form-page .field-hint { color: var(--pr-muted); font-size: 11px; margin-top: 7px; }
        .pr-form-page .pr-side-card { padding: 22px; }
    </style>
@endsection

@section('content')
    <div class="pr-form-page container-fluid px-3 px-lg-4 py-4">
        <div class="pr-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="pr-eyebrow mb-2">Production / New order</div>
                    <h1 class="mb-2">Add production order</h1>
                    <p class="pr-meta mb-0">Create a new production run. The production number is generated automatically.</p>
                </div>
                <a href="{{ route('production-orders.index') }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">arrow_back</span>Back to production orders</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger text-white" role="alert">
                <strong>Production order could not be saved.</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="pr-card">
                    <form action="{{ route('production-orders.store') }}" method="POST">
                        @csrf

                        <div class="pr-section-title mb-4"><span class="pr-section-icon">01</span><div><h5 class="mb-1">Order information</h5><p class="pr-meta mb-0">Which product you are making and where materials are sourced.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="product_variant_id" class="form-label">Product variant <span class="text-danger">*</span></label>
                                <select id="product_variant_id" name="product_variant_id" class="form-select @error('product_variant_id') is-invalid @enderror" required>
                                    <option value="">Select product variant</option>
                                    @foreach ($variants as $variant)
                                        <option value="{{ $variant->id }}" @selected((string) old('product_variant_id') === (string) $variant->id)>{{ $variant->name ?? ('Variant #' . $variant->id) }}</option>
                                    @endforeach
                                </select>
                                @error('product_variant_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="source_warehouse_id" class="form-label">Source warehouse <span class="text-danger">*</span></label>
                                <select id="source_warehouse_id" name="source_warehouse_id" class="form-select @error('source_warehouse_id') is-invalid @enderror" required>
                                    <option value="">Select warehouse</option>
                                    @foreach ($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}" @selected((string) old('source_warehouse_id') === (string) $warehouse->id)>{{ $warehouse->warehouse_name ?? $warehouse->name ?? ('Warehouse #' . $warehouse->id) }}</option>
                                    @endforeach
                                </select>
                                <div class="field-hint">Raw materials will be drawn from this warehouse.</div>
                                @error('source_warehouse_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4"></div>
                        <div class="pr-section-title mb-4"><span class="pr-section-icon">02</span><div><h5 class="mb-1">Quantity</h5><p class="pr-meta mb-0">How many units you plan to produce.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="planned_qty" class="form-label">Planned quantity <span class="text-danger">*</span></label>
                                <input id="planned_qty" name="planned_qty" type="number" min="1" step="1" value="{{ old('planned_qty') }}" class="form-control @error('planned_qty') is-invalid @enderror" required>
                                <div class="field-hint">Total units you plan to produce.</div>
                                @error('planned_qty') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4"></div>
                        <div class="pr-section-title mb-4"><span class="pr-section-icon">03</span><div><h5 class="mb-1">Schedule</h5><p class="pr-meta mb-0">When production starts and should finish.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="start_date" class="form-label">Start date <span class="text-danger">*</span></label>
                                <input id="start_date" name="start_date" type="date" value="{{ old('start_date') }}" class="form-control @error('start_date') is-invalid @enderror" required>
                                @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="due_date" class="form-label">Due date <span class="text-danger">*</span></label>
                                <input id="due_date" name="due_date" type="date" value="{{ old('due_date') }}" class="form-control @error('due_date') is-invalid @enderror" required>
                                <div class="field-hint">The date production should finish.</div>
                                @error('due_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4"></div>
                        <div class="pr-section-title mb-4"><span class="pr-section-icon">04</span><div><h5 class="mb-1">Status</h5><p class="pr-meta mb-0">Current progress of this production order.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="status" class="form-label">Order status <span class="text-danger">*</span></label>
                                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    @foreach (\App\Models\ProductionOrder::STATUSES as $value => $label)
                                        <option value="{{ $value }}" @selected(old('status', 'planned') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4"></div>
                        <div class="pr-section-title mb-4"><span class="pr-section-icon">05</span><div><h5 class="mb-1">Notes</h5><p class="pr-meta mb-0">Internal remarks about this production order.</p></div></div>
                        <div class="row g-4">
                            <div class="col-12">
                                <label for="remarks" class="form-label">Remarks</label>
                                <textarea id="remarks" name="remarks" maxlength="255" rows="3" class="form-control @error('remarks') is-invalid @enderror" placeholder="Optional notes about this production order">{{ old('remarks') }}</textarea>
                                @error('remarks') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4 d-flex flex-wrap gap-2"><button type="submit" class="btn pr-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">check</span>Save production order</button><a href="{{ route('production-orders.index') }}" class="btn btn-outline-secondary mb-0">Cancel</a></div>
                    </form>
                </div>
            </div>
            <div class="col-xl-4"><div class="pr-side-card"><div class="d-flex gap-3 align-items-start"><div class="pr-section-icon"><span class="material-symbols-rounded">lightbulb</span></div><div><h5 class="mb-2">Before you save</h5><p class="pr-meta mb-0">The production number is generated automatically. After saving, open the order to add the materials it will consume.</p></div></div></div></div>
        </div>
    </div>
@endsection