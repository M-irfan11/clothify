@extends('layout.master')

@section('head')
    <style>
        .poi-form-page { --po-purple: #7041a5; --po-purple-soft: #f0e9f8; --po-ink: #242136; --po-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .poi-form-page .po-topbar, .poi-form-page .po-card, .poi-form-page .po-stat, .poi-form-page .po-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .poi-form-page .po-topbar { padding: 24px 28px; }
        .poi-form-page .po-eyebrow { color: var(--po-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .poi-form-page h1, .poi-form-page h5, .poi-form-page .po-value { color: var(--po-ink); }
        .poi-form-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .poi-form-page .po-meta { color: var(--po-muted); font-size: 13px; }
        .poi-form-page .po-primary { background: var(--po-purple); border-color: var(--po-purple); color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .poi-form-page .po-primary:hover { background: #5f3590; border-color: #5f3590; color: #fff; }
        .poi-form-page .po-section-title { align-items: center; display: flex; gap: 12px; }
        .poi-form-page .po-section-icon { align-items: center; background: var(--po-purple-soft); border-radius: 10px; color: var(--po-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; flex-shrink: 0; }
        .poi-form-page .po-badge { background: #eeeaf3; border-radius: 999px; color: #5e566d; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; }
        .poi-form-page .po-badge-success { background: #d4f1df; color: #146c3c; }
        .poi-form-page .po-badge-danger { background: #fde4e4; color: #b42318; }
        .poi-form-page .po-badge-warning { background: #fff3d9; color: #966500; }
        .poi-form-page .po-badge-info { background: #e3f0ff; color: #1f5fa8; }
        .poi-form-page .po-card { padding: 28px; }
        .poi-form-page .form-label { color: #393349; font-size: 12px; font-weight: 700; margin-bottom: 8px; }
        .poi-form-page .form-control, .poi-form-page .form-select { border: 1px solid #e2dee9; border-radius: 9px; color: #3d384b; min-height: 45px; }
        .poi-form-page .form-control:disabled, .poi-form-page .form-control[readonly] { background: #f6f4f9; }
        .poi-form-page .form-control:focus, .poi-form-page .form-select:focus { border-color: var(--po-purple); box-shadow: 0 0 0 .2rem rgba(112, 65, 165, .12); }
        .poi-form-page .field-hint { color: var(--po-muted); font-size: 11px; margin-top: 7px; }
        .poi-form-page .po-side-card { padding: 22px; }
        .poi-form-page .po-total-box { background: var(--po-purple-soft); border-radius: 12px; padding: 14px 18px; }
        .poi-form-page .po-total-box .po-total-value { color: var(--po-purple); font-size: 22px; font-weight: 700; }
        .poi-form-page .po-qc-check { border-radius: 12px; font-size: 13px; font-weight: 600; padding: 12px 16px; }
        .poi-form-page .po-qc-check.ok { background: #d4f1df; color: #146c3c; }
        .poi-form-page .po-qc-check.bad { background: #fde4e4; color: #b42318; }
        @media (max-width: 767.98px) { .poi-form-page .po-topbar, .poi-form-page .po-card { padding: 20px; } }
    </style>
@endsection

@section('content')
    <div class="poi-form-page container-fluid px-3 px-lg-4 py-4">
        <div class="po-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="po-eyebrow mb-2">Procurement / New item</div>
                    <h1 class="mb-2">Add PO item</h1>
                    <p class="po-meta mb-0">Add a material line to a purchase order with its quantity and unit price.</p>
                </div>
                <a href="{{ route('purchase_order_items.index') }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">arrow_back</span>Back to PO items</a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="po-card">
                    <form action="{{ route('purchase_order_items.store') }}" method="POST">
                        @csrf

                        <div class="po-section-title mb-4"><span class="po-section-icon">01</span><div><h5 class="mb-1">Order &amp; material</h5><p class="po-meta mb-0">Which purchase order this line belongs to and what is being bought.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="purchase_order_id" class="form-label">Purchase order <span class="text-danger">*</span></label>
                                <select id="purchase_order_id" name="purchase_order_id" class="form-select @error('purchase_order_id') is-invalid @enderror" required>
                                    <option value="">Select purchase order</option>
                                    @foreach ($purchaseOrders as $purchaseOrder)
                                        <option value="{{ $purchaseOrder->id }}" @selected((string) old('purchase_order_id', request('purchase_order_id')) === (string) $purchaseOrder->id)>{{ $purchaseOrder->po_no }}</option>
                                    @endforeach
                                </select>
                                @error('purchase_order_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="material_id" class="form-label">Material <span class="text-danger">*</span></label>
                                <select id="material_id" name="material_id" class="form-select @error('material_id') is-invalid @enderror" required>
                                    <option value="">Select material</option>
                                    @foreach ($materials as $material)
                                        <option value="{{ $material->id }}" @selected((string) old('material_id') === (string) $material->id)>{{ $material->material_name }}</option>
                                    @endforeach
                                </select>
                                @error('material_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4"></div>
                        <div class="po-section-title mb-4"><span class="po-section-icon">02</span><div><h5 class="mb-1">Quantity &amp; pricing</h5><p class="po-meta mb-0">Ordered quantity and the price per unit.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="ordered_qty" class="form-label">Ordered qty <span class="text-danger">*</span></label>
                                <input id="ordered_qty" name="ordered_qty" type="number" min="0.001" step="0.001" value="{{ old('ordered_qty') }}" class="form-control @error('ordered_qty') is-invalid @enderror" placeholder="0.000" required>
                                <div class="field-hint">Quantity requested from the supplier.</div>
                                @error('ordered_qty') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="unit_price" class="form-label">Unit price <span class="text-danger">*</span></label>
                                <input id="unit_price" name="unit_price" type="number" min="0" step="0.01" value="{{ old('unit_price') }}" class="form-control @error('unit_price') is-invalid @enderror" placeholder="0.00" required>
                                <div class="field-hint">Price of a single unit before tax.</div>
                                @error('unit_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12"><div class="po-total-box d-flex align-items-center justify-content-between"><span class="po-meta">Line total (auto-calculated)</span><span class="po-total-value" id="line_total_preview">0.00</span></div></div>
                        </div>

                        <div class="border-top mt-4 pt-4 d-flex flex-wrap gap-2"><button type="submit" class="btn po-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">check</span>Save PO item</button><a href="{{ route('purchase_order_items.index') }}" class="btn btn-outline-secondary mb-0">Cancel</a></div>
                    </form>
                </div>
            </div>
            <div class="col-xl-4"><div class="po-side-card"><div class="d-flex gap-3 align-items-start"><div class="po-section-icon"><span class="material-symbols-rounded">lightbulb</span></div><div><h5 class="mb-2">Before you save</h5><p class="po-meta mb-0">Line total is calculated as ordered quantity times unit price. Received, accepted and rejected quantities can be recorded later from the edit page once the goods arrive.</p></div></div></div></div>
        </div>
    </div>

    <script>
        (function () {
            var qty = document.getElementById('ordered_qty');
            var price = document.getElementById('unit_price');
            var total = document.getElementById('line_total_preview');
            function update() {
                var value = (parseFloat(qty.value) || 0) * (parseFloat(price.value) || 0);
                total.textContent = value.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }
            qty.addEventListener('input', update);
            price.addEventListener('input', update);
            update();
        })();
    </script>
@endsection