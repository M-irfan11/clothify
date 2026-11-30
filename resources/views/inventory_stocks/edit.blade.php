@extends('layout.master')

@section('head')
    <style>
        .inv-form-page { --inv-purple: #7041a5; --inv-purple-soft: #f0e9f8; --inv-ink: #242136; --inv-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .inv-form-page .inv-topbar, .inv-form-page .inv-card, .inv-form-page .inv-stat, .inv-form-page .inv-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .inv-form-page .inv-topbar { padding: 24px 28px; }
        .inv-form-page .inv-eyebrow { color: var(--inv-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .inv-form-page h1, .inv-form-page h5, .inv-form-page .inv-value { color: var(--inv-ink); }
        .inv-form-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .inv-form-page .inv-meta { color: var(--inv-muted); font-size: 13px; }
        .inv-form-page .inv-primary { box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .inv-form-page .inv-section-title { align-items: center; display: flex; gap: 12px; }
        .inv-form-page .inv-section-icon { align-items: center; background: var(--inv-purple-soft); border-radius: 10px; color: var(--inv-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; }
        .inv-form-page .inv-badge { border-radius: 999px; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; background: #eeeaf3; color: #5e566d; }
        .inv-form-page .inv-type-material { background: #f0e9f8; color: #7041a5; }
        .inv-form-page .inv-type-product { background: #e3f0ff; color: #1f5fa8; }
        .inv-form-page .inv-stock-in { background: #d4f1df; color: #146c3c; }
        .inv-form-page .inv-stock-reserved { background: #fff3d9; color: #966500; }
        .inv-form-page .inv-stock-empty { background: #fde4e4; color: #b42318; }
        @media (max-width: 767.98px) { .inv-form-page .inv-topbar, .inv-form-page .inv-card { padding: 20px; } }
        .inv-form-page .inv-card { padding: 28px; }
        .inv-form-page .form-label { color: #393349; font-size: 12px; font-weight: 700; margin-bottom: 8px; }
        .inv-form-page .form-control, .inv-form-page .form-select { border: 1px solid #e2dee9; border-radius: 9px; color: #3d384b; min-height: 45px; }
        .inv-form-page .form-control:focus, .inv-form-page .form-select:focus { border-color: var(--inv-purple); box-shadow: 0 0 0 .2rem rgba(112, 65, 165, .12); }
        .inv-form-page .field-hint { color: var(--inv-muted); font-size: 11px; margin-top: 7px; }
        .inv-form-page .inv-side-card { padding: 22px; }
        .inv-form-page .inv-total-box { background: var(--inv-purple-soft); border-radius: 12px; padding: 14px 18px; }
        .inv-form-page .inv-total-box .inv-total-value { color: var(--inv-purple); font-size: 22px; font-weight: 700; }
    </style>
@endsection

@section('content')
    <div class="inv-form-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif

        <div class="inv-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="inv-eyebrow mb-2">Inventory / Edit stock</div>
                    <h1 class="mb-2">Edit inventory stock #{{ $inventoryStock->id }}</h1>
                    <p class="inv-meta mb-0">Update the warehouse, item and quantity details of this stock record.</p>
                </div>
                <a href="{{ route('inventory_stocks.show', $inventoryStock) }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">visibility</span>View stock</a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="inv-card">
                    <form action="{{ route('inventory_stocks.update', $inventoryStock) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="inv-section-title mb-4"><span class="inv-section-icon">01</span><div><h5 class="mb-1">Stock information</h5><p class="inv-meta mb-0">Where the stock is kept and which item it belongs to.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="warehouse_id" class="form-label">Warehouse <span class="text-danger">*</span></label>
                                <select id="warehouse_id" name="warehouse_id" class="form-select @error('warehouse_id') is-invalid @enderror" required>
                                    @foreach ($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}" @selected((int) old('warehouse_id', $inventoryStock->warehouse_id) === (int) $warehouse->id)>{{ $warehouse->warehouse_name }} ({{ $warehouse->warehouse_code }})</option>
                                    @endforeach
                                </select>
                                <div class="field-hint">The warehouse that holds this stock.</div>
                                @error('warehouse_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6"></div>
                            <div class="col-md-6">
                                <label for="material_id" class="form-label">Material</label>
                                <select id="material_id" name="material_id" class="form-select @error('material_id') is-invalid @enderror">
                                    <option value="">Select material</option>
                                    @foreach ($materials as $material)
                                        <option value="{{ $material->id }}" @selected((int) old('material_id', $inventoryStock->material_id) === (int) $material->id)>{{ $material->material_name }} ({{ $material->material_code }})</option>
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
                                        <option value="{{ $variant->id }}" @selected((int) old('product_variant_id', $inventoryStock->product_variant_id) === (int) $variant->id)>{{ $variant->sku }} - {{ $variant->product->product_name ?? 'Product' }} ({{ $variant->size }}, {{ $variant->color }})</option>
                                    @endforeach
                                </select>
                                <div class="field-hint">Choose this or a material.</div>
                                @error('product_variant_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4"></div>
                        <div class="inv-section-title mb-4"><span class="inv-section-icon">02</span><div><h5 class="mb-1">Quantity</h5><p class="inv-meta mb-0">Total and reserved stock quantity.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="quantity" class="form-label">Total quantity <span class="text-danger">*</span></label>
                                <input id="quantity" name="quantity" type="number" min="0" step="0.001" inputmode="decimal" value="{{ old('quantity', $inventoryStock->quantity) }}" class="form-control calc @error('quantity') is-invalid @enderror" placeholder="0.000" required>
                                <div class="field-hint">Use decimals for KG, meter or cone-based stock.</div>
                                @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="reserved_qty" class="form-label">Reserved quantity <span class="text-danger">*</span></label>
                                <input id="reserved_qty" name="reserved_qty" type="number" min="0" step="0.001" inputmode="decimal" value="{{ old('reserved_qty', $inventoryStock->reserved_qty) }}" class="form-control calc @error('reserved_qty') is-invalid @enderror" placeholder="0.000" required>
                                <div class="field-hint">Reserved quantity cannot exceed total quantity.</div>
                                @error('reserved_qty') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12"><div class="inv-total-box d-flex align-items-center justify-content-between"><span class="inv-meta">Available quantity (auto-calculated)</span><span class="inv-total-value" id="available_preview">0.000</span></div></div>
                        </div>

                        <div class="border-top mt-4 pt-4 d-flex flex-wrap gap-2"><button type="submit" class="btn bg-gradient-dark inv-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">check</span>Update stock</button><a href="{{ route('inventory_stocks.index') }}" class="btn btn-outline-secondary mb-0">Cancel</a></div>
                    </form>
                </div>
            </div>
            <div class="col-xl-4"><div class="inv-side-card"><div class="d-flex gap-3 align-items-start"><div class="inv-section-icon"><span class="material-symbols-rounded">lightbulb</span></div><div><h5 class="mb-2">Before you save</h5><p class="inv-meta mb-0">Available quantity is total quantity minus reserved quantity. Select either a material or a product variant, not both.</p></div></div></div></div>
        </div>
    </div>

    <script>
        (function () {
            var fields = document.querySelectorAll('.calc');
            var preview = document.getElementById('available_preview');
            function num(id) { return parseFloat(document.getElementById(id).value) || 0; }
            function update() {
                var available = num('quantity') - num('reserved_qty');
                preview.textContent = available.toLocaleString(undefined, { minimumFractionDigits: 3, maximumFractionDigits: 3 });
                preview.style.color = available < 0 ? '#b42318' : '';
            }
            fields.forEach(function (el) { el.addEventListener('input', update); });
            update();
        })();
    </script>
@endsection