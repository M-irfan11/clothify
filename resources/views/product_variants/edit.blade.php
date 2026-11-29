@extends('layout.master')

@section('head')
    <style>
        .pv-form-page { --pv-purple: #7041a5; --pv-purple-soft: #f0e9f8; --pv-ink: #242136; --pv-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .pv-form-page .pv-topbar, .pv-form-page .pv-card, .pv-form-page .pv-stat, .pv-form-page .pv-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .pv-form-page .pv-topbar { padding: 24px 28px; }
        .pv-form-page .pv-eyebrow { color: var(--pv-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .pv-form-page h1, .pv-form-page h5, .pv-form-page .pv-value { color: var(--pv-ink); }
        .pv-form-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .pv-form-page .pv-meta { color: var(--pv-muted); font-size: 13px; }
        .pv-form-page .pv-primary { box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .pv-form-page .pv-section-title { align-items: center; display: flex; gap: 12px; }
        .pv-form-page .pv-section-icon { align-items: center; background: var(--pv-purple-soft); border-radius: 10px; color: var(--pv-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; }
        .pv-form-page .pv-badge { border-radius: 999px; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; }
        .pv-form-page .pv-status-active { background: #d4f1df; color: #146c3c; }
        .pv-form-page .pv-status-inactive { background: #fde4e4; color: #b42318; }
        .pv-form-page .pv-card { padding: 28px; }
        .pv-form-page .form-label { color: #393349; font-size: 12px; font-weight: 700; margin-bottom: 8px; }
        .pv-form-page .form-control, .pv-form-page .form-select { border: 1px solid #e2dee9; border-radius: 9px; color: #3d384b; min-height: 45px; }
        .pv-form-page .form-control:focus, .pv-form-page .form-select:focus { border-color: var(--pv-purple); box-shadow: 0 0 0 .2rem rgba(112, 65, 165, .12); }
        .pv-form-page .field-hint { color: var(--pv-muted); font-size: 11px; margin-top: 7px; }
        .pv-form-page .pv-side-card { padding: 22px; }
        .pv-form-page .pv-total-box { background: var(--pv-purple-soft); border-radius: 12px; padding: 14px 18px; }
        .pv-form-page .pv-total-box .pv-total-value { color: var(--pv-purple); font-size: 22px; font-weight: 700; }
        @media (max-width: 767.98px) { .pv-form-page .pv-topbar, .pv-form-page .pv-card { padding: 20px; } }
    </style>
@endsection

@section('content')
    <div class="pv-form-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif
        <div class="pv-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="pv-eyebrow mb-2">Inventory / Edit variant</div>
                    <h1 class="mb-2">Edit {{ $product_variant->sku }}</h1>
                    <p class="pv-meta mb-0">Update the variant details, pricing and stock settings.</p>
                </div>
                <a href="{{ route('product_variants.show', $product_variant) }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">visibility</span>View variant</a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="pv-card">
                    <form action="{{ route('product_variants.update', $product_variant) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="pv-section-title mb-4"><span class="pv-section-icon">01</span><div><h5 class="mb-1">Variant information</h5><p class="pv-meta mb-0">Which product this is and how it is identified.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="product_id" class="form-label">Product <span class="text-danger">*</span></label>
                                <select id="product_id" name="product_id" class="form-select @error('product_id') is-invalid @enderror" required>
                                    <option value="">Select product</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}" @selected((int) old('product_id', $product_variant->product_id) === (int) $product->id)>{{ $product->product_name }}</option>
                                    @endforeach
                                </select>
                                @error('product_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="sku" class="form-label">SKU <span class="text-danger">*</span></label>
                                <input id="sku" name="sku" type="text" maxlength="40" value="{{ old('sku', $product_variant->sku) }}" class="form-control @error('sku') is-invalid @enderror" placeholder="e.g. TSH-BLK-M" required>
                                <div class="field-hint">A unique stock keeping unit code for this variant.</div>
                                @error('sku') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="size" class="form-label">Size <span class="text-danger">*</span></label>
                                <select id="size" name="size" class="form-select @error('size') is-invalid @enderror" required>
                                    <option value="">Select size</option>
                                    @foreach (['S', 'M', 'L', 'XL', 'XXL'] as $size)
                                        <option value="{{ $size }}" @selected(old('size', $product_variant->size) === $size)>{{ $size }}</option>
                                    @endforeach
                                </select>
                                @error('size') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="color" class="form-label">Color <span class="text-danger">*</span></label>
                                <input id="color" name="color" type="text" maxlength="30" value="{{ old('color', $product_variant->color) }}" class="form-control @error('color') is-invalid @enderror" placeholder="e.g. Black" required>
                                @error('color') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4"></div>
                        <div class="pv-section-title mb-4"><span class="pv-section-icon">02</span><div><h5 class="mb-1">Pricing</h5><p class="pv-meta mb-0">Cost price and selling price of this variant.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="cost_price" class="form-label">Cost price <span class="text-danger">*</span></label>
                                <input id="cost_price" name="cost_price" type="number" min="0" step="0.01" value="{{ old('cost_price', $product_variant->cost_price) }}" class="form-control calc @error('cost_price') is-invalid @enderror" placeholder="0.00" required>
                                <div class="field-hint">What it costs you to make or buy one unit.</div>
                                @error('cost_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="selling_price" class="form-label">Selling price <span class="text-danger">*</span></label>
                                <input id="selling_price" name="selling_price" type="number" min="0" step="0.01" value="{{ old('selling_price', $product_variant->selling_price) }}" class="form-control calc @error('selling_price') is-invalid @enderror" placeholder="0.00" required>
                                <div class="field-hint">The price one unit is sold for.</div>
                                @error('selling_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12"><div class="pv-total-box d-flex align-items-center justify-content-between"><span class="pv-meta">Margin per unit (auto-calculated)</span><span class="pv-total-value" id="margin_preview">0.00</span></div></div>
                        </div>

                        <div class="border-top mt-4 pt-4"></div>
                        <div class="pv-section-title mb-4"><span class="pv-section-icon">03</span><div><h5 class="mb-1">Stock &amp; status</h5><p class="pv-meta mb-0">Reorder threshold and availability.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="reorder_level" class="form-label">Reorder level</label>
                                <input id="reorder_level" name="reorder_level" type="number" min="0" value="{{ old('reorder_level', $product_variant->reorder_level) }}" class="form-control @error('reorder_level') is-invalid @enderror" placeholder="0">
                                <div class="field-hint">Reorder when stock falls to this quantity.</div>
                                @error('reorder_level') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="status" class="form-label">Status</label>
                                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                                    @foreach (['active', 'inactive'] as $status)
                                        <option value="{{ $status }}" @selected(old('status', $product_variant->status) === $status)>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4 d-flex flex-wrap gap-2"><button type="submit" class="btn pv-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">check</span>Update variant</button><a href="{{ route('product_variants.show', $product_variant) }}" class="btn btn-outline-secondary mb-0">Cancel</a></div>
                    </form>
                </div>
            </div>
            <div class="col-xl-4"><div class="pv-side-card"><div class="d-flex gap-3 align-items-start"><div class="pv-section-icon"><span class="material-symbols-rounded">lightbulb</span></div><div><h5 class="mb-2">Before you save</h5><p class="pv-meta mb-0">SKU must be unique. Margin is calculated as selling price minus cost price.</p></div></div></div></div>
        </div>
    </div>

    <script>
        (function () {
            var fields = document.querySelectorAll('.calc');
            var preview = document.getElementById('margin_preview');
            function num(id) { return parseFloat(document.getElementById(id).value) || 0; }
            function update() {
                var margin = num('selling_price') - num('cost_price');
                preview.textContent = margin.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }
            fields.forEach(function (el) { el.addEventListener('input', update); });
            update();
        })();
    </script>
@endsection