@extends('layout.master')

@section('head')
    <style>
        .so-form-page { --so-purple: #7041a5; --so-purple-soft: #f0e9f8; --so-ink: #242136; --so-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .so-form-page .so-topbar, .so-form-page .so-card, .so-form-page .so-stat, .so-form-page .so-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .so-form-page .so-topbar { padding: 24px 28px; }
        .so-form-page .so-eyebrow { color: var(--so-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .so-form-page h1, .so-form-page h5, .so-form-page .so-value { color: var(--so-ink); }
        .so-form-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .so-form-page .so-meta { color: var(--so-muted); font-size: 13px; }
        .so-form-page .so-primary { box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .so-form-page .so-section-title { align-items: center; display: flex; gap: 12px; }
        .so-form-page .so-section-icon { align-items: center; background: var(--so-purple-soft); border-radius: 10px; color: var(--so-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; }
        .so-form-page .so-badge { border-radius: 999px; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; background: var(--so-purple-soft); color: var(--so-purple); }
        .so-form-page .so-side-card { padding: 22px; }
        .so-form-page .so-card { padding: 28px; }
        .so-form-page .form-label { color: #393349; font-size: 12px; font-weight: 700; margin-bottom: 8px; }
        .so-form-page .form-control, .so-form-page .form-select { border: 1px solid #e2dee9; border-radius: 9px; color: #3d384b; min-height: 45px; }
        .so-form-page .form-control:focus, .so-form-page .form-select:focus { border-color: var(--so-purple); box-shadow: 0 0 0 .2rem rgba(112, 65, 165, .12); }
        .so-form-page .field-hint { color: var(--so-muted); font-size: 11px; margin-top: 7px; }
        @media (max-width: 767.98px) { .so-form-page .so-topbar, .so-form-page .so-card { padding: 20px; } }
    </style>
@endsection

@section('content')
@php
    $shipLabel = $shipment->shipment_no ?? ('#' . $shipment->id);
@endphp
    <div class="so-form-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif
        <div class="so-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="so-eyebrow mb-2">Shipments / Edit item</div>
                    <h1 class="mb-2">Edit shipment item</h1>
                    <p class="so-meta mb-0">Update the quantity or the linked sales order item. (Shipment {{ $shipLabel }})</p>
                </div>
                <a href="{{ route('shipments.items.index', $shipment) }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">arrow_back</span>Back to shipment items</a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="so-card">
                    <form action="{{ route('shipments.items.update', [$shipment, $item]) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="so-section-title mb-4"><span class="so-section-icon">01</span><div><h5 class="mb-1">Item information</h5><p class="so-meta mb-0">Which order item is shipped and how many.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="sales_order_item_id" class="form-label">Sales order item <span class="text-danger">*</span></label>
                                <select id="sales_order_item_id" name="sales_order_item_id" class="form-select @error('sales_order_item_id') is-invalid @enderror" required>
                                    @foreach ($salesOrderItems as $soi)
                                        <option value="{{ $soi->id }}" data-variant="{{ $soi->product_variant_id }}" @selected((int) old('sales_order_item_id', $item->sales_order_item_id) === (int) $soi->id)>{{ $soi->salesOrder->order_no ?? 'Order' }} — {{ $soi->productVariant->sku ?? $soi->productVariant->name ?? 'Variant #' . $soi->product_variant_id }}</option>
                                    @endforeach
                                </select>
                                <div class="field-hint">Only items from this shipment's sales order are shown.</div>
                                @error('sales_order_item_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="product_variant_id" class="form-label">Product variant ID <span class="text-danger">*</span></label>
                                <input id="product_variant_id" name="product_variant_id" type="number" min="1" value="{{ old('product_variant_id', $item->product_variant_id) }}" class="form-control @error('product_variant_id') is-invalid @enderror" readonly required>
                                <div class="field-hint">Filled automatically from the selected sales order item.</div>
                                @error('product_variant_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="shipped_qty" class="form-label">Shipped quantity <span class="text-danger">*</span></label>
                                <input id="shipped_qty" name="shipped_qty" type="number" min="1" step="1" value="{{ old('shipped_qty', $item->shipped_qty) }}" class="form-control @error('shipped_qty') is-invalid @enderror" placeholder="e.g. 250" required>
                                <div class="field-hint">Quantity sent in this shipment only.</div>
                                @error('shipped_qty') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4 d-flex flex-wrap gap-2"><button type="submit" class="btn so-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">save</span>Save changes</button><a href="{{ route('shipments.items.index', $shipment) }}" class="btn btn-outline-secondary mb-0">Cancel</a></div>
                    </form>
                </div>
            </div>
            <div class="col-xl-4"><div class="so-side-card"><div class="d-flex gap-3 align-items-start"><div class="so-section-icon"><span class="material-symbols-rounded">info</span></div><div><h5 class="mb-2">Editing this item</h5><p class="so-meta mb-0">Each sales order item can appear only once in a shipment. Change the quantity here if the shipped amount was entered wrongly.</p></div></div></div></div>
        </div>
    </div>

    <script>
        (function () {
            var select = document.getElementById('sales_order_item_id');
            var variant = document.getElementById('product_variant_id');
            function sync() {
                var opt = select.options[select.selectedIndex];
                if (opt && opt.dataset.variant) { variant.value = opt.dataset.variant; }
            }
            select.addEventListener('change', sync);
            sync();
        })();
    </script>
@endsection
