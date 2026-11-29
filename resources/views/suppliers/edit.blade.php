@extends('layout.master')

@section('head')
    <style>
        .sup-form-page { --sup-purple: #7041a5; --sup-purple-soft: #f0e9f8; --sup-ink: #242136; --sup-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .sup-form-page .sup-form-topbar, .sup-form-page .sup-form-card, .sup-form-page .sup-help-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .sup-form-page .sup-form-topbar { padding: 24px 28px; }
        .sup-form-page .sup-eyebrow { color: var(--sup-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .sup-form-page h1, .sup-form-page h5 { color: var(--sup-ink); }
        .sup-form-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .sup-form-page .sup-meta { color: var(--sup-muted); font-size: 13px; }
        .sup-form-page .sup-form-card { padding: 28px; }
        .sup-form-page .sup-section-title { align-items: center; display: flex; gap: 12px; }
        .sup-form-page .sup-section-number { align-items: center; background: var(--sup-purple-soft); border-radius: 10px; color: var(--sup-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; }
        .sup-form-page .form-label { color: #393349; font-size: 12px; font-weight: 700; margin-bottom: 8px; }
        .sup-form-page .form-control, .sup-form-page .form-select { border: 1px solid #e2dee9; border-radius: 9px; color: #3d384b; min-height: 45px; }
        .sup-form-page textarea.form-control { min-height: 90px; }
        .sup-form-page .form-control:focus, .sup-form-page .form-select:focus { border-color: var(--sup-purple); box-shadow: 0 0 0 .2rem rgba(112, 65, 165, .12); }
        .sup-form-page .field-hint { color: var(--sup-muted); font-size: 11px; margin-top: 7px; }
        .sup-form-page .sup-primary { background: var(--sup-purple); border: 0; color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .sup-form-page .sup-primary:hover { background: #5d318f; color: #fff; }
        .sup-form-page .sup-help-card { padding: 22px; }
        .sup-form-page .sup-help-icon { align-items: center; background: var(--sup-purple-soft); border-radius: 10px; color: var(--sup-purple); display: flex; height: 36px; justify-content: center; width: 36px; }
        @media (max-width: 767.98px) { .sup-form-page .sup-form-topbar, .sup-form-page .sup-form-card { padding: 20px; } }
    </style>
@endsection

@section('content')
    <div class="sup-form-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        <div class="sup-form-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="sup-eyebrow mb-2">Procurement / Edit supplier</div>
                    <h1 class="mb-2">Edit supplier</h1>
                    <p class="sup-meta mb-0">Update the details for {{ $supplier->company_name }}.</p>
                </div>
                <a href="{{ route('suppliers.show', $supplier) }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">visibility</span>View supplier</a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="sup-form-card">
                    <form action="{{ route('suppliers.update', $supplier) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="sup-section-title mb-4"><span class="sup-section-number">01</span><div><h5 class="mb-1">Company &amp; contact</h5><p class="sup-meta mb-0">Keep the supplier identity and contact information up to date.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="supplier_code" class="form-label">Supplier code <span class="text-danger">*</span></label>
                                <input id="supplier_code" name="supplier_code" type="text" maxlength="30" value="{{ old('supplier_code', $supplier->supplier_code) }}" class="form-control @error('supplier_code') is-invalid @enderror" required>
                                <div class="field-hint">A short unique code used to identify this supplier.</div>
                                @error('supplier_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="company_name" class="form-label">Company name <span class="text-danger">*</span></label>
                                <input id="company_name" name="company_name" type="text" maxlength="150" value="{{ old('company_name', $supplier->company_name) }}" class="form-control @error('company_name') is-invalid @enderror" required>
                                <div class="field-hint">The registered or trading name of the company.</div>
                                @error('company_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="contact_person" class="form-label">Contact person <span class="text-danger">*</span></label>
                                <input id="contact_person" name="contact_person" type="text" maxlength="100" value="{{ old('contact_person', $supplier->contact_person) }}" class="form-control @error('contact_person') is-invalid @enderror" required>
                                <div class="field-hint">Main person to reach for orders and queries.</div>
                                @error('contact_person') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                                <input id="phone" name="phone" type="tel" maxlength="20" value="{{ old('phone', $supplier->phone) }}" class="form-control @error('phone') is-invalid @enderror" required>
                                <div class="field-hint">Include the country or area code if needed.</div>
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email <span class="text-secondary">(optional)</span></label>
                                <input id="email" name="email" type="email" maxlength="150" value="{{ old('email', $supplier->email) }}" class="form-control @error('email') is-invalid @enderror">
                                <div class="field-hint">Used for purchase orders and invoices.</div>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="supplier_type" class="form-label">Supplier type <span class="text-danger">*</span></label>
                                <select id="supplier_type" name="supplier_type" class="form-select @error('supplier_type') is-invalid @enderror" required>
                                    @foreach (\App\Models\Supplier::TYPES as $value => $label)
                                        <option value="{{ $value }}" @selected(old('supplier_type', $supplier->supplier_type) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="field-hint">Categorise what this supplier provides.</div>
                                @error('supplier_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                                <textarea id="address" name="address" rows="3" maxlength="255" class="form-control @error('address') is-invalid @enderror" required>{{ old('address', $supplier->address) }}</textarea>
                                <div class="field-hint">Full business or warehouse address.</div>
                                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="sup-section-title mt-5 mb-4"><span class="sup-section-number">02</span><div><h5 class="mb-1">Terms &amp; status</h5><p class="sup-meta mb-0">Review payment terms, lead time and current status.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="payment_terms_days" class="form-label">Payment terms (days) <span class="text-danger">*</span></label>
                                <input id="payment_terms_days" name="payment_terms_days" type="number" min="0" step="1" value="{{ old('payment_terms_days', $supplier->payment_terms_days) }}" class="form-control @error('payment_terms_days') is-invalid @enderror" required>
                                <div class="field-hint">Number of days allowed to settle an invoice.</div>
                                @error('payment_terms_days') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="lead_time_days" class="form-label">Lead time (days) <span class="text-danger">*</span></label>
                                <input id="lead_time_days" name="lead_time_days" type="number" min="0" step="1" value="{{ old('lead_time_days', $supplier->lead_time_days) }}" class="form-control @error('lead_time_days') is-invalid @enderror" required>
                                <div class="field-hint">Typical days from order to delivery.</div>
                                @error('lead_time_days') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="rating" class="form-label">Rating <span class="text-secondary">(optional, 0.00–9.99)</span></label>
                                <input id="rating" name="rating" type="number" min="0" max="9.99" step="0.01" value="{{ old('rating', $supplier->rating) }}" class="form-control @error('rating') is-invalid @enderror" placeholder="e.g. 4.50">
                                <div class="field-hint">Your internal performance score for this supplier.</div>
                                @error('rating') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    @foreach (\App\Models\Supplier::STATUSES as $value => $label)
                                        <option value="{{ $value }}" @selected(old('status', $supplier->status) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="field-hint">Inactive suppliers stay on record but are marked unavailable.</div>
                                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="border-top mt-4 pt-4 d-flex flex-wrap gap-2"><button type="submit" class="btn sup-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">save</span>Save changes</button><a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary mb-0">Cancel</a></div>
                    </form>
                </div>
            </div>
            <div class="col-xl-4"><div class="sup-help-card"><div class="d-flex gap-3 align-items-start"><div class="sup-help-icon"><span class="material-symbols-rounded">info</span></div><div><h5 class="mb-2">Editing this supplier</h5><p class="sup-meta mb-0">Changing the supplier code may affect duplicate validation. Review payment terms and lead time before saving.</p></div></div></div></div>
        </div>
    </div>
@endsection