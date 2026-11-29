@extends('layout.master')

@section('head')
    <style>
        .po-form-page { --po-purple: #7041a5; --po-purple-soft: #f0e9f8; --po-ink: #242136; --po-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .po-form-page .po-topbar, .po-form-page .po-card, .po-form-page .po-stat, .po-form-page .po-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .po-form-page .po-topbar { padding: 24px 28px; }
        .po-form-page .po-eyebrow { color: var(--po-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .po-form-page h1, .po-form-page h5, .po-form-page .po-value { color: var(--po-ink); }
        .po-form-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .po-form-page .po-meta { color: var(--po-muted); font-size: 13px; }
        .po-form-page .po-primary { box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .po-form-page .po-section-title { align-items: center; display: flex; gap: 12px; }
        .po-form-page .po-section-icon { align-items: center; background: var(--po-purple-soft); border-radius: 10px; color: var(--po-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; }
        .po-form-page .po-badge { border-radius: 999px; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; }
        .po-form-page .po-card { padding: 28px; }
        .po-form-page .form-label { color: #393349; font-size: 12px; font-weight: 700; margin-bottom: 8px; }
        .po-form-page .form-control, .po-form-page .form-select { border: 1px solid #e2dee9; border-radius: 9px; color: #3d384b; min-height: 45px; }
        .po-form-page textarea.form-control { min-height: 90px; }
        .po-form-page .form-control:focus, .po-form-page .form-select:focus { border-color: var(--po-purple); box-shadow: 0 0 0 .2rem rgba(112, 65, 165, .12); }
        .po-form-page .field-hint { color: var(--po-muted); font-size: 11px; margin-top: 7px; }
        .po-form-page .po-side-card { padding: 22px; }
        .po-form-page .po-total-box { background: var(--po-purple-soft); border-radius: 12px; padding: 14px 18px; }
        .po-form-page .po-total-box .po-total-value { color: var(--po-purple); font-size: 22px; font-weight: 700; }
        @media (max-width: 767.98px) { .po-form-page .po-topbar, .po-form-page .po-card { padding: 20px; } }
        .po-form-page .po-badge { background: #eeeaf3; color: #5e566d; }
        .po-form-page .po-status-draft { background: #eeeaf3; color: #5e566d; }
        .po-form-page .po-status-pending { background: #fff3d9; color: #966500; }
        .po-form-page .po-status-approved { background: #e3f0ff; color: #1f5fa8; }
        .po-form-page .po-status-ordered { background: #f0e9f8; color: #7041a5; }
        .po-form-page .po-status-sent { background: #f0e9f8; color: #7041a5; }
        .po-form-page .po-status-confirmed { background: #e3f0ff; color: #1f5fa8; }
        .po-form-page .po-status-partially_received { background: #e0f5f5; color: #157a7a; }
        .po-form-page .po-status-received { background: #dff3ea; color: #1b7a4b; }
        .po-form-page .po-status-completed { background: #d4f1df; color: #146c3c; }
        .po-form-page .po-status-cancelled { background: #fde4e4; color: #b42318; }
        .po-form-page .po-pay-unpaid { background: #fde4e4; color: #b42318; }
        .po-form-page .po-pay-partial { background: #fff3d9; color: #966500; }
        .po-form-page .po-pay-paid { background: #d4f1df; color: #146c3c; }
    </style>
@endsection

@section('content')
    <div class="po-form-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif

        <div class="po-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div><div class="po-eyebrow mb-2">Procurement / Edit order</div><h1 class="mb-2">Edit {{ $purchaseOrder->po_no }}</h1><p class="po-meta mb-0">Update the order details, pricing and payment information.</p></div>
                <a href="{{ route('purchase_orders.show', $purchaseOrder) }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">visibility</span>View order</a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="po-card">
                    <form action="{{ route('purchase_orders.update', $purchaseOrder) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="po-section-title mb-4"><span class="po-section-icon">01</span><div><h5 class="mb-1">Order information</h5><p class="po-meta mb-0">Which supplier you are buying from and where goods are received.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="po_no" class="form-label">PO number <span class="text-danger">*</span></label>
                                <input id="po_no" name="po_no" type="text" maxlength="30" value="{{ old('po_no', $purchaseOrder->po_no) }}" class="form-control @error('po_no') is-invalid @enderror" placeholder="e.g. PO-2026-0001" required>
                                @error('po_no') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="so_no" class="form-label">SO number <span class="text-danger">*</span></label>
                                <input id="so_no" name="so_no" type="text" maxlength="30" value="{{ old('so_no', $purchaseOrder->so_no) }}" class="form-control @error('so_no') is-invalid @enderror" placeholder="e.g. SO-2026-0145" required>
                                <div class="field-hint">The sales order this purchase is linked to.</div>
                                @error('so_no') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="supplier_id" class="form-label">Supplier <span class="text-danger">*</span></label>
                                <select id="supplier_id" name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror" required>
                                    <option value="">Select supplier</option>
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" @selected((string) old('supplier_id', $purchaseOrder->supplier_id) === (string) $supplier->id)>{{ $supplier->company_name }} ({{ $supplier->supplier_code }})</option>
                                    @endforeach
                                </select>
                                @error('supplier_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="warehouse_id" class="form-label">Receiving warehouse <span class="text-danger">*</span></label>
                                <select id="warehouse_id" name="warehouse_id" class="form-select @error('warehouse_id') is-invalid @enderror" required>
                                    <option value="">Select warehouse</option>
                                    @foreach ($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}" @selected((string) old('warehouse_id', $purchaseOrder->warehouse_id) === (string) $warehouse->id)>{{ $warehouse->warehouse_name }}</option>
                                    @endforeach
                                </select>
                                <div class="field-hint">Raw materials will be received into this warehouse.</div>
                                @error('warehouse_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4"></div>
                        <div class="po-section-title mb-4"><span class="po-section-icon">02</span><div><h5 class="mb-1">Dates</h5><p class="po-meta mb-0">Order, expected delivery and receiving dates.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-4">
                                <label for="order_date" class="form-label">Order date <span class="text-danger">*</span></label>
                                <input id="order_date" name="order_date" type="date" value="{{ old('order_date', $purchaseOrder->order_date?->format('Y-m-d')) }}" class="form-control @error('order_date') is-invalid @enderror" required>
                                @error('order_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="expected_date" class="form-label">Expected date <span class="text-danger">*</span></label>
                                <input id="expected_date" name="expected_date" type="date" value="{{ old('expected_date', $purchaseOrder->expected_date?->format('Y-m-d')) }}" class="form-control @error('expected_date') is-invalid @enderror" required>
                                <div class="field-hint">The date the supplier should deliver.</div>
                                @error('expected_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="received_date" class="form-label">Received date</label>
                                <input id="received_date" name="received_date" type="date" value="{{ old('received_date', $purchaseOrder->received_date?->format('Y-m-d')) }}" class="form-control @error('received_date') is-invalid @enderror">
                                <div class="field-hint">Fill in once the goods arrive (optional).</div>
                                @error('received_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4"></div>
                        <div class="po-section-title mb-4"><span class="po-section-icon">03</span><div><h5 class="mb-1">Pricing</h5><p class="po-meta mb-0">Subtotal and tax amount.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="subtotal" class="form-label">Subtotal <span class="text-danger">*</span></label>
                                <input id="subtotal" name="subtotal" type="number" min="0" step="0.01" value="{{ old('subtotal', $purchaseOrder->subtotal) }}" class="form-control calc @error('subtotal') is-invalid @enderror" placeholder="0.00" required>
                                <div class="field-hint">Total before tax.</div>
                                @error('subtotal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="tax_amount" class="form-label">Tax amount</label>
                                <input id="tax_amount" name="tax_amount" type="number" min="0" step="0.01" value="{{ old('tax_amount', $purchaseOrder->tax_amount) }}" class="form-control calc @error('tax_amount') is-invalid @enderror" placeholder="0.00">
                                <div class="field-hint">Tax added to the subtotal (optional).</div>
                                @error('tax_amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12"><div class="po-total-box d-flex align-items-center justify-content-between"><span class="po-meta">Total amount (auto-calculated)</span><span class="po-total-value" id="total_preview">0.00</span></div></div>
                        </div>

                        <div class="border-top mt-4 pt-4"></div>
                        <div class="po-section-title mb-4"><span class="po-section-icon">04</span><div><h5 class="mb-1">Payment &amp; status</h5><p class="po-meta mb-0">Current payment and order progress.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-4">
                                <label for="paid_amount" class="form-label">Paid amount</label>
                                <input id="paid_amount" name="paid_amount" type="number" min="0" step="0.01" value="{{ old('paid_amount', $purchaseOrder->paid_amount) }}" class="form-control @error('paid_amount') is-invalid @enderror" placeholder="0.00">
                                <div class="field-hint">Amount paid to the supplier so far (optional).</div>
                                @error('paid_amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="payment_status" class="form-label">Payment status <span class="text-danger">*</span></label>
                                <select id="payment_status" name="payment_status" class="form-select @error('payment_status') is-invalid @enderror" required>
                                    @foreach (\App\Models\PurchaseOrder::PAYMENT_STATUSES as $value => $label)
                                        <option value="{{ $value }}" @selected(old('payment_status', $purchaseOrder->payment_status) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('payment_status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="status" class="form-label">Order status <span class="text-danger">*</span></label>
                                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    @foreach (\App\Models\PurchaseOrder::STATUSES as $value => $label)
                                        <option value="{{ $value }}" @selected(old('status', $purchaseOrder->status) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4"></div>
                        <div class="po-section-title mb-4"><span class="po-section-icon">05</span><div><h5 class="mb-1">Notes</h5><p class="po-meta mb-0">Internal remarks about this purchase order.</p></div></div>
                        <div class="row g-4">
                            <div class="col-12">
                                <label for="remarks" class="form-label">Remarks</label>
                                <textarea id="remarks" name="remarks" maxlength="255" rows="3" class="form-control @error('remarks') is-invalid @enderror" placeholder="Optional notes about this order">{{ old('remarks', $purchaseOrder->remarks) }}</textarea>
                                @error('remarks') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4 d-flex flex-wrap gap-2"><button type="submit" class="btn po-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">save</span>Save changes</button><a href="{{ route('purchase_orders.show', $purchaseOrder) }}" class="btn btn-outline-secondary mb-0">Cancel</a></div>
                    </form>
                </div>
            </div>
            <div class="col-xl-4"><div class="po-side-card"><div class="d-flex gap-3 align-items-start"><div class="po-section-icon"><span class="material-symbols-rounded">info</span></div><div><h5 class="mb-2">Editing this order</h5><p class="po-meta mb-0">Total amount is recalculated automatically from subtotal and tax when you save.</p></div></div></div></div>
        </div>
    </div>

    <script>
        (function () {
            var fields = document.querySelectorAll('.calc');
            var preview = document.getElementById('total_preview');
            function num(id) { return parseFloat(document.getElementById(id).value) || 0; }
            function update() {
                var total = num('subtotal') + num('tax_amount');
                preview.textContent = total.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }
            fields.forEach(function (el) { el.addEventListener('input', update); });
            update();
        })();
    </script>
@endsection
