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
        .so-form-page .so-badge { border-radius: 999px; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; }
        .so-form-page .sh-status-draft { background: #eceaf1; color: #5e566d; }
        .so-form-page .sh-status-dispatched { background: #e3f0ff; color: #1f5fa8; }
        .so-form-page .sh-status-in_transit { background: #fff3d9; color: #966500; }
        .so-form-page .sh-status-delivered { background: #d4f1df; color: #146c3c; }
        .so-form-page .sh-status-cancelled { background: #fde4e4; color: #b42318; }
        .so-form-page .so-card { padding: 28px; }
        .so-form-page .form-label { color: #393349; font-size: 12px; font-weight: 700; margin-bottom: 8px; }
        .so-form-page .form-control, .so-form-page .form-select { border: 1px solid #e2dee9; border-radius: 9px; color: #3d384b; min-height: 45px; }
        .so-form-page textarea.form-control { min-height: 90px; }
        .so-form-page .form-control:focus, .so-form-page .form-select:focus { border-color: var(--so-purple); box-shadow: 0 0 0 .2rem rgba(112, 65, 165, .12); }
        .so-form-page .field-hint { color: var(--so-muted); font-size: 11px; margin-top: 7px; }
        .so-form-page .so-side-card { padding: 22px; }
        @media (max-width: 767.98px) { .so-form-page .so-topbar, .so-form-page .so-card { padding: 20px; } }
    </style>
@endsection

@section('content')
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
                    <div class="so-eyebrow mb-2">Sales / Edit shipment</div>
                    <h1 class="mb-2">Edit {{ $shipment->shipment_no }}</h1>
                    <p class="so-meta mb-0">Update the carrier, dates and delivery status of this shipment.</p>
                </div>
                <a href="{{ route('shipments.show', $shipment) }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">visibility</span>View shipment</a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="so-card">
                    <form action="{{ route('shipments.update', $shipment) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="so-section-title mb-4"><span class="so-section-icon">01</span><div><h5 class="mb-1">Shipment information</h5><p class="so-meta mb-0">Which order is being shipped and by whom.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="sales_order_id" class="form-label">Sales order <span class="text-danger">*</span></label>
                                <select id="sales_order_id" name="sales_order_id" class="form-select @error('sales_order_id') is-invalid @enderror" required>
                                    @foreach ($salesOrders as $so)
                                        <option value="{{ $so->id }}" @selected((int) old('sales_order_id', $shipment->sales_order_id) === (int) $so->id)>{{ $so->order_no }} — {{ $so->customer->name ?? $so->customer->company_name ?? '#'.$so->customer_id }}</option>
                                    @endforeach
                                </select>
                                @error('sales_order_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    @foreach (\App\Models\Shipment::STATUSES as $s)
                                        <option value="{{ $s }}" @selected(old('status', $shipment->status) === $s)>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                                    @endforeach
                                </select>
                                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="carrier_name" class="form-label">Carrier name</label>
                                <input id="carrier_name" name="carrier_name" type="text" maxlength="100" value="{{ old('carrier_name', $shipment->carrier_name) }}" class="form-control @error('carrier_name') is-invalid @enderror" placeholder="e.g. Sundarban Courier">
                                @error('carrier_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="tracking_no" class="form-label">Tracking number</label>
                                <input id="tracking_no" name="tracking_no" type="text" maxlength="80" value="{{ old('tracking_no', $shipment->tracking_no) }}" class="form-control @error('tracking_no') is-invalid @enderror" placeholder="Carrier tracking / consignment no.">
                                <div class="field-hint">Optional. Provided by the carrier.</div>
                                @error('tracking_no') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4"></div>
                        <div class="so-section-title mb-4"><span class="so-section-icon">02</span><div><h5 class="mb-1">Dates</h5><p class="so-meta mb-0">Dispatch and delivery timeline.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="shipment_date" class="form-label">Shipment date <span class="text-danger">*</span></label>
                                <input id="shipment_date" name="shipment_date" type="date" value="{{ old('shipment_date', $shipment->shipment_date?->format('Y-m-d')) }}" class="form-control @error('shipment_date') is-invalid @enderror" required>
                                @error('shipment_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="expected_delivery_date" class="form-label">Expected delivery date</label>
                                <input id="expected_delivery_date" name="expected_delivery_date" type="date" value="{{ old('expected_delivery_date', $shipment->expected_delivery_date?->format('Y-m-d')) }}" class="form-control @error('expected_delivery_date') is-invalid @enderror">
                                <div class="field-hint">Must be on or after the shipment date.</div>
                                @error('expected_delivery_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="delivered_date" class="form-label">Delivered date</label>
                                <input id="delivered_date" name="delivered_date" type="date" value="{{ old('delivered_date', $shipment->delivered_date?->format('Y-m-d')) }}" class="form-control @error('delivered_date') is-invalid @enderror">
                                <div class="field-hint">Fill this in when the buyer has received the shipment.</div>
                                @error('delivered_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4"></div>
                        <div class="so-section-title mb-4"><span class="so-section-icon">03</span><div><h5 class="mb-1">Notes</h5><p class="so-meta mb-0">Internal remarks about this shipment.</p></div></div>
                        <div class="row g-4">
                            <div class="col-12">
                                <label for="remarks" class="form-label">Remarks</label>
                                <textarea id="remarks" name="remarks" maxlength="255" rows="3" class="form-control @error('remarks') is-invalid @enderror" placeholder="Optional notes about this shipment">{{ old('remarks', $shipment->remarks) }}</textarea>
                                @error('remarks') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4 d-flex flex-wrap gap-2"><button type="submit" class="btn so-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">save</span>Save changes</button><a href="{{ route('shipments.index') }}" class="btn btn-outline-secondary mb-0">Cancel</a></div>
                    </form>
                </div>
            </div>
            <div class="col-xl-4"><div class="so-side-card"><div class="d-flex gap-3 align-items-start"><div class="so-section-icon"><span class="material-symbols-rounded">info</span></div><div><h5 class="mb-2">Editing this shipment</h5><p class="so-meta mb-0">The shipment number cannot be changed. Set the status to Delivered and fill in the delivered date once the buyer receives the goods.</p></div></div></div></div>
        </div>
    </div>
@endsection