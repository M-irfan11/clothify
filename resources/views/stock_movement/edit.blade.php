@extends('layout.master')

@section('head')
    <style>
        .sm-form-page { --sm-purple: #7041a5; --sm-purple-soft: #f0e9f8; --sm-ink: #242136; --sm-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .sm-form-page .sm-topbar, .sm-form-page .sm-card, .sm-form-page .sm-stat, .sm-form-page .sm-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .sm-form-page .sm-topbar { padding: 24px 28px; }
        .sm-form-page .sm-eyebrow { color: var(--sm-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .sm-form-page h1, .sm-form-page h5, .sm-form-page .sm-value { color: var(--sm-ink); }
        .sm-form-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .sm-form-page .sm-meta { color: var(--sm-muted); font-size: 13px; }
        .sm-form-page .sm-primary { background: var(--sm-purple); border-color: var(--sm-purple); color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .sm-form-page .sm-primary:hover { background: #5f3490; border-color: #5f3490; color: #fff; }
        .sm-form-page .sm-section-title { align-items: center; display: flex; gap: 12px; }
        .sm-form-page .sm-section-icon { align-items: center; background: var(--sm-purple-soft); border-radius: 10px; color: var(--sm-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; flex-shrink: 0; }
        .sm-form-page .sm-badge { background: #eeeaf3; border-radius: 999px; color: #5e566d; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; }
        .sm-form-page .sm-dir-in { background: #dff3ea; color: #1b7a4b; }
        .sm-form-page .sm-dir-out { background: #fde4e4; color: #b42318; }
        .sm-form-page .sm-qty-in { color: #1b7a4b; font-weight: 700; }
        .sm-form-page .sm-qty-out { color: #b42318; font-weight: 700; }
        .sm-form-page .sm-card { padding: 28px; }
        .sm-form-page .form-label { color: #393349; font-size: 12px; font-weight: 700; margin-bottom: 8px; }
        .sm-form-page .form-control, .sm-form-page .form-select { border: 1px solid #e2dee9; border-radius: 9px; color: #3d384b; min-height: 45px; }
        .sm-form-page textarea.form-control { min-height: 90px; }
        .sm-form-page .form-control:focus, .sm-form-page .form-select:focus { border-color: var(--sm-purple); box-shadow: 0 0 0 .2rem rgba(112, 65, 165, .12); }
        .sm-form-page .field-hint { color: var(--sm-muted); font-size: 11px; margin-top: 7px; }
        .sm-form-page .sm-side-card { padding: 22px; }
        @media (max-width: 767.98px) { .sm-form-page .sm-topbar, .sm-form-page .sm-card { padding: 20px; } }
    </style>
@endsection

@section('content')
    <div class="sm-form-page container-fluid px-3 px-lg-4 py-4">
        <div class="sm-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="sm-eyebrow mb-2">Inventory / Edit movement</div>
                    <h1 class="mb-2">Edit Stock Movement #{{ $stockMovement->id }}</h1>
                    <p class="sm-meta mb-0">Update the item, quantity and reference of this stock movement.</p>
                </div>
                <a href="{{ route('stock_movements.show', $stockMovement) }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">visibility</span>View movement</a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="sm-card">
                    <form action="{{ route('stock_movements.update', $stockMovement) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="sm-section-title mb-4"><span class="sm-section-icon">01</span><div><h5 class="mb-1">Movement information</h5><p class="sm-meta mb-0">Where, when and what kind of movement this is.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="warehouse_id" class="form-label">Warehouse <span class="text-danger">*</span></label>
                                <select id="warehouse_id" name="warehouse_id" class="form-select @error('warehouse_id') is-invalid @enderror" required>
                                    @foreach ($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}" @selected((int) old('warehouse_id', $stockMovement->warehouse_id) === (int) $warehouse->id)>{{ $warehouse->warehouse_name }} ({{ $warehouse->warehouse_code }})</option>
                                    @endforeach
                                </select>
                                @error('warehouse_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="movement_type" class="form-label">Movement type <span class="text-danger">*</span></label>
                                <select id="movement_type" name="movement_type" class="form-select @error('movement_type') is-invalid @enderror" required>
                                    @foreach (\App\Models\stock_movement::MOVEMENT_TYPES as $value => $label)
                                        <option value="{{ $value }}" @selected(old('movement_type', $stockMovement->movement_type) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('movement_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="movement_date" class="form-label">Movement date <span class="text-danger">*</span></label>
                                <input id="movement_date" name="movement_date" type="datetime-local" value="{{ old('movement_date', $stockMovement->movement_date->format('Y-m-d\TH:i')) }}" class="form-control @error('movement_date') is-invalid @enderror" required>
                                @error('movement_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4"></div>
                        <div class="sm-section-title mb-4"><span class="sm-section-icon">02</span><div><h5 class="mb-1">Inventory item</h5><p class="sm-meta mb-0">Choose either a material or a product variant.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="material_id" class="form-label">Material</label>
                                <select id="material_id" name="material_id" class="form-select @error('material_id') is-invalid @enderror">
                                    <option value="">Select material</option>
                                    @foreach ($materials as $material)
                                        <option value="{{ $material->id }}" @selected((int) old('material_id', $stockMovement->material_id) === (int) $material->id)>{{ $material->material_name }} ({{ $material->material_code }})</option>
                                    @endforeach
                                </select>
                                <div class="field-hint">Choose this or a product variant.</div>
                                @error('material_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="product_variant_id" class="form-label">Product variant</label>
                                <select id="product_variant_id" name="product_variant_id" class="form-select @error('product_variant_id') is-invalid @enderror">
                                    <option value="">Select product variant</option>
                                    @foreach ($variants as $variant)
                                        <option value="{{ $variant->id }}" @selected((int) old('product_variant_id', $stockMovement->product_variant_id) === (int) $variant->id)>{{ $variant->sku }} - {{ $variant->product->product_name ?? 'Product' }} ({{ $variant->size }}, {{ $variant->color }})</option>
                                    @endforeach
                                </select>
                                <div class="field-hint">Choose this or a material.</div>
                                @error('product_variant_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4"></div>
                        <div class="sm-section-title mb-4"><span class="sm-section-icon">03</span><div><h5 class="mb-1">Quantity &amp; cost</h5><p class="sm-meta mb-0">Signed quantity and optional unit cost.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="quantity" class="form-label">Signed quantity <span class="text-danger">*</span></label>
                                <input id="quantity" name="quantity" type="number" step="0.001" value="{{ old('quantity', $stockMovement->quantity) }}" class="form-control @error('quantity') is-invalid @enderror" placeholder="0.000" required>
                                <div class="field-hint">IN movements use a positive amount; OUT movements use a negative amount.</div>
                                @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="unit_cost" class="form-label">Unit cost</label>
                                <input id="unit_cost" name="unit_cost" type="number" min="0" step="0.01" value="{{ old('unit_cost', $stockMovement->unit_cost) }}" class="form-control @error('unit_cost') is-invalid @enderror" placeholder="0.00">
                                <div class="field-hint">Cost per unit (optional).</div>
                                @error('unit_cost') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4"></div>
                        <div class="sm-section-title mb-4"><span class="sm-section-icon">04</span><div><h5 class="mb-1">Reference</h5><p class="sm-meta mb-0">Link this movement to another record (optional).</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="reference_type" class="form-label">Reference type</label>
                                <select id="reference_type" name="reference_type" class="form-select @error('reference_type') is-invalid @enderror">
                                    <option value="">No reference</option>
                                    @foreach (\App\Models\stock_movement::REFERENCE_TYPES as $value => $label)
                                        <option value="{{ $value }}" @selected(old('reference_type', $stockMovement->reference_type) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('reference_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="reference_id" class="form-label">Reference ID</label>
                                <input id="reference_id" name="reference_id" type="number" min="1" step="1" value="{{ old('reference_id', $stockMovement->reference_id) }}" class="form-control @error('reference_id') is-invalid @enderror" placeholder="e.g. 105">
                                @error('reference_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4"></div>
                        <div class="sm-section-title mb-4"><span class="sm-section-icon">05</span><div><h5 class="mb-1">Notes</h5><p class="sm-meta mb-0">Internal remarks about this stock movement.</p></div></div>
                        <div class="row g-4">
                            <div class="col-12">
                                <label for="remarks" class="form-label">Remarks</label>
                                <textarea id="remarks" name="remarks" maxlength="255" rows="3" class="form-control @error('remarks') is-invalid @enderror" placeholder="Optional notes about this movement">{{ old('remarks', $stockMovement->remarks) }}</textarea>
                                @error('remarks') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4 d-flex flex-wrap gap-2"><button type="submit" class="btn sm-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">save</span>Save changes</button><a href="{{ route('stock_movements.show', $stockMovement) }}" class="btn btn-outline-secondary mb-0">Cancel</a></div>
                    </form>
                </div>
            </div>
            <div class="col-xl-4"><div class="sm-side-card"><div class="d-flex gap-3 align-items-start"><div class="sm-section-icon"><span class="material-symbols-rounded">info</span></div><div><h5 class="mb-2">Editing this movement</h5><p class="sm-meta mb-0">Use a positive quantity for IN movements and a negative quantity for OUT movements. Choose either a material or a product variant.</p></div></div></div></div>
        </div>
    </div>
@endsection