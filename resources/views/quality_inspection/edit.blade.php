@extends('layout.master')

@section('head')
    <style>
        .qi-form-page { --po-purple: #7041a5; --po-purple-soft: #f0e9f8; --po-ink: #242136; --po-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .qi-form-page .qi-topbar, .qi-form-page .qi-card, .qi-form-page .qi-stat, .qi-form-page .qi-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .qi-form-page .qi-topbar { padding: 24px 28px; }
        .qi-form-page .qi-eyebrow { color: var(--po-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .qi-form-page h1, .qi-form-page h5, .qi-form-page .qi-value { color: var(--po-ink); }
        .qi-form-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .qi-form-page .qi-meta { color: var(--po-muted); font-size: 13px; }
        .qi-form-page .qi-primary { background: var(--po-purple); border-color: var(--po-purple); color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .qi-form-page .qi-primary:hover { background: #5f3590; border-color: #5f3590; color: #fff; }
        .qi-form-page .qi-section-title { align-items: center; display: flex; gap: 12px; }
        .qi-form-page .qi-section-icon { align-items: center; background: var(--po-purple-soft); border-radius: 10px; color: var(--po-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; flex-shrink: 0; }
        .qi-form-page .qi-badge { background: #eeeaf3; border-radius: 999px; color: #5e566d; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; }
        .qi-form-page .qi-type-incoming_material { background: #e3f0ff; color: #1f5fa8; }
        .qi-form-page .qi-type-in_process { background: #fff3d9; color: #966500; }
        .qi-form-page .qi-type-final_product { background: #d4f1df; color: #146c3c; }
        .qi-form-page .qi-rate-good { background: #d4f1df; color: #146c3c; }
        .qi-form-page .qi-rate-mid { background: #fff3d9; color: #966500; }
        .qi-form-page .qi-rate-low { background: #fde4e4; color: #b42318; }
        .qi-form-page .qi-danger { color: #b42318 !important; }

        .qi-form-page .qi-card { padding: 28px; }
        .qi-form-page .form-label { color: #393349; font-size: 12px; font-weight: 700; margin-bottom: 8px; }
        .qi-form-page .form-control, .qi-form-page .form-select { border: 1px solid #e2dee9; border-radius: 9px; color: #3d384b; min-height: 45px; }
        .qi-form-page textarea.form-control { min-height: 90px; }
        .qi-form-page .form-control:focus, .qi-form-page .form-select:focus { border-color: var(--po-purple); box-shadow: 0 0 0 .2rem rgba(112, 65, 165, .12); }
        .qi-form-page .field-hint { color: var(--po-muted); font-size: 11px; margin-top: 7px; }
        .qi-form-page .qi-side-card { padding: 22px; }
        .qi-form-page .qi-total-box { background: var(--po-purple-soft); border-radius: 12px; padding: 14px 18px; }
        .qi-form-page .qi-total-box .qi-total-value { color: var(--po-purple); font-size: 22px; font-weight: 700; }
        @media (max-width: 767.98px) { .qi-form-page .qi-topbar, .qi-form-page .qi-card { padding: 20px; } }
    </style>
@endsection

@section('content')
    <div class="qi-form-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif

        <div class="qi-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div><div class="qi-eyebrow mb-2">Quality Control / Edit inspection</div><h1 class="mb-2">Edit {{ $inspection->inspection_no }}</h1><p class="qi-meta mb-0">Update the inspected item, quantities and defect notes.</p></div>
                <a href="{{ route('quality_inspections.show', $inspection) }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">visibility</span>View inspection</a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="qi-card">
                    <form action="{{ route('quality_inspections.update', $inspection) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="qi-section-title mb-4"><span class="qi-section-icon">01</span><div><h5 class="mb-1">Inspection information</h5><p class="qi-meta mb-0">Inspection number, type, date and the person who inspected.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="inspection_no" class="form-label">Inspection no <span class="text-danger">*</span></label>
                                <input id="inspection_no" name="inspection_no" type="text" maxlength="30" value="{{ old('inspection_no', $inspection->inspection_no) }}" class="form-control @error('inspection_no') is-invalid @enderror" placeholder="e.g. QI-2026-0001" required>
                                @error('inspection_no') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="inspection_type" class="form-label">Inspection type <span class="text-danger">*</span></label>
                                <select id="inspection_type" name="inspection_type" class="form-select @error('inspection_type') is-invalid @enderror" required>
                                    @foreach (\App\Models\QualityInspection::TYPES as $value => $label)
                                        <option value="{{ $value }}" @selected(old('inspection_type', $inspection->inspection_type) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="field-hint">Incoming material, in-process or final product.</div>
                                @error('inspection_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="inspected_by" class="form-label">Inspected by <span class="text-danger">*</span></label>
                                <select id="inspected_by" name="inspected_by" class="form-select @error('inspected_by') is-invalid @enderror" required>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}" @selected((string) old('inspected_by', $inspection->inspected_by) === (string) $user->id)>{{ $user->name }}</option>
                                    @endforeach
                                </select>
                                @error('inspected_by') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="inspection_date" class="form-label">Inspection date <span class="text-danger">*</span></label>
                                <input id="inspection_date" name="inspection_date" type="date" value="{{ old('inspection_date', $inspection->inspection_date->format('Y-m-d')) }}" class="form-control @error('inspection_date') is-invalid @enderror" required>
                                @error('inspection_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4"></div>
                        <div class="qi-section-title mb-4"><span class="qi-section-icon">02</span><div><h5 class="mb-1">Inspected item</h5><p class="qi-meta mb-0">What was inspected. The fields change with the inspection type.</p></div></div>
                        <div class="qi-meta mb-3" id="type_hint">Select an inspection type above to choose the item.</div>
                        <div class="row g-4">
                            {{-- Incoming material --}}
                            <div class="col-md-6 type-field" data-types="incoming_material">
                                <label for="purchase_order_item_id" class="form-label">Purchase order item</label>
                                <select id="purchase_order_item_id" name="purchase_order_item_id" class="form-select @error('purchase_order_item_id') is-invalid @enderror">
                                    <option value="">Select PO item</option>
                                    @foreach ($purchaseOrderItems as $item)
                                        <option value="{{ $item->id }}" @selected((string) old('purchase_order_item_id', $inspection->purchase_order_item_id) === (string) $item->id)>{{ $item->purchaseOrder->po_no ?? 'PO' }} - {{ $item->material->material_name ?? 'Item #'.$item->id }}</option>
                                    @endforeach
                                </select>
                                <div class="field-hint">The purchase order line being received.</div>
                                @error('purchase_order_item_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 type-field" data-types="incoming_material">
                                <label for="material_id" class="form-label">Material</label>
                                <select id="material_id" name="material_id" class="form-select @error('material_id') is-invalid @enderror">
                                    <option value="">Select material</option>
                                    @foreach ($materials as $material)
                                        <option value="{{ $material->id }}" @selected((string) old('material_id', $inspection->material_id) === (string) $material->id)>{{ $material->material_name }} ({{ $material->material_code }})</option>
                                    @endforeach
                                </select>
                                @error('material_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- In process / Final product --}}
                            <div class="col-md-6 type-field" data-types="in_process,final_product">
                                <label for="production_order_id" class="form-label">Production order</label>
                                <select id="production_order_id" name="production_order_id" class="form-select @error('production_order_id') is-invalid @enderror">
                                    <option value="">Select production order</option>
                                    @foreach ($productionOrders as $productionOrder)
                                        <option value="{{ $productionOrder->id }}" @selected((string) old('production_order_id', $inspection->production_order_id) === (string) $productionOrder->id)>{{ $productionOrder->production_no ?? 'PRD #'.$productionOrder->id }}</option>
                                    @endforeach
                                </select>
                                @error('production_order_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 type-field" data-types="in_process,final_product">
                                <label for="product_variant_id" class="form-label">Product variant</label>
                                <select id="product_variant_id" name="product_variant_id" class="form-select @error('product_variant_id') is-invalid @enderror">
                                    <option value="">Select product variant</option>
                                    @foreach ($productVariants as $variant)
                                        <option value="{{ $variant->id }}" @selected((string) old('product_variant_id', $inspection->product_variant_id) === (string) $variant->id)>{{ $variant->sku }} - {{ $variant->product->product_name ?? 'Product' }} ({{ $variant->size }}, {{ $variant->color }})</option>
                                    @endforeach
                                </select>
                                @error('product_variant_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4"></div>
                        <div class="qi-section-title mb-4"><span class="qi-section-icon">03</span><div><h5 class="mb-1">Quantities</h5><p class="qi-meta mb-0">Inspection result counts.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-3 col-6">
                                <label for="inspected_qty" class="form-label">Inspected qty <span class="text-danger">*</span></label>
                                <input id="inspected_qty" name="inspected_qty" type="number" min="0" step="0.001" value="{{ old('inspected_qty', $inspection->inspected_qty) }}" class="form-control calc @error('inspected_qty') is-invalid @enderror" placeholder="0" required>
                                @error('inspected_qty') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-3 col-6">
                                <label for="passed_qty" class="form-label">Passed qty <span class="text-danger">*</span></label>
                                <input id="passed_qty" name="passed_qty" type="number" min="0" step="0.001" value="{{ old('passed_qty', $inspection->passed_qty) }}" class="form-control calc @error('passed_qty') is-invalid @enderror" required>
                                @error('passed_qty') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-3 col-6">
                                <label for="rejected_qty" class="form-label">Rejected qty <span class="text-danger">*</span></label>
                                <input id="rejected_qty" name="rejected_qty" type="number" min="0" step="0.001" value="{{ old('rejected_qty', $inspection->rejected_qty) }}" class="form-control calc @error('rejected_qty') is-invalid @enderror" required>
                                @error('rejected_qty') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-3 col-6">
                                <label for="rework_qty" class="form-label">Rework qty <span class="text-danger">*</span></label>
                                <input id="rework_qty" name="rework_qty" type="number" min="0" step="0.001" value="{{ old('rework_qty', $inspection->rework_qty) }}" class="form-control calc @error('rework_qty') is-invalid @enderror" required>
                                @error('rework_qty') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <div class="qi-total-box d-flex align-items-center justify-content-between">
                                    <span class="qi-meta">Pass rate (auto-calculated)<span class="d-block" id="sum_hint" style="font-size: 11px;"></span></span>
                                    <span class="qi-total-value" id="rate_preview">0.0%</span>
                                </div>
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4"></div>
                        <div class="qi-section-title mb-4"><span class="qi-section-icon">04</span><div><h5 class="mb-1">Notes</h5><p class="qi-meta mb-0">Defect details and internal remarks.</p></div></div>
                        <div class="row g-4">
                            <div class="col-12">
                                <label for="defect_details" class="form-label">Defect details</label>
                                <textarea id="defect_details" name="defect_details" rows="3" class="form-control @error('defect_details') is-invalid @enderror" placeholder="Describe any defects found (optional)">{{ old('defect_details', $inspection->defect_details) }}</textarea>
                                @error('defect_details') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label for="remarks" class="form-label">Remarks</label>
                                <textarea id="remarks" name="remarks" rows="3" class="form-control @error('remarks') is-invalid @enderror" placeholder="Optional notes about this inspection">{{ old('remarks', $inspection->remarks) }}</textarea>
                                @error('remarks') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4 d-flex flex-wrap gap-2"><button type="submit" class="btn qi-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">check</span>Update inspection</button><a href="{{ route('quality_inspections.show', $inspection) }}" class="btn btn-outline-secondary mb-0">Cancel</a></div>
                    </form>
                </div>
            </div>
            <div class="col-xl-4"><div class="qi-side-card"><div class="d-flex gap-3 align-items-start"><div class="qi-section-icon"><span class="material-symbols-rounded">lightbulb</span></div><div><h5 class="mb-2">Before you save</h5><p class="qi-meta mb-0">Passed, rejected and rework quantities together should not exceed the inspected quantity. Pass rate is passed qty divided by inspected qty.</p></div></div></div></div>
        </div>
    </div>

    <script>
        (function () {
            const typeSelect = document.getElementById('inspection_type');
            const fields = document.querySelectorAll('.type-field');
            const hint = document.getElementById('type_hint');

            function toggleFields(clearHidden) {
                const current = typeSelect.value;
                hint.style.display = current ? 'none' : '';
                fields.forEach(function (el) {
                    const show = el.dataset.types.split(',').includes(current);
                    el.style.display = show ? '' : 'none';
                    if (!show && clearHidden) {
                        // hidden field-er value muche dei, jate onno type-er value save na hoy
                        el.querySelectorAll('select').forEach(function (s) { s.value = ''; });
                    }
                });
            }
            typeSelect.addEventListener('change', function () { toggleFields(true); });
            toggleFields(false);

            const rate = document.getElementById('rate_preview');
            const sumHint = document.getElementById('sum_hint');
            function num(id) { return parseFloat(document.getElementById(id).value) || 0; }
            function update() {
                const inspected = num('inspected_qty');
                const passed = num('passed_qty');
                const used = passed + num('rejected_qty') + num('rework_qty');
                rate.textContent = (inspected > 0 ? (passed / inspected) * 100 : 0).toFixed(1) + '%';
                if (used > inspected) {
                    sumHint.textContent = 'Passed + rejected + rework (' + used + ') is more than inspected qty.';
                    sumHint.style.color = '#b42318';
                } else {
                    sumHint.textContent = '';
                }
            }
            document.querySelectorAll('.calc').forEach(function (el) { el.addEventListener('input', update); });
            update();
        })();
    </script>
@endsection