@extends('layout.master')

@section('head')
    <style>
        .cust-form-page { --cust-purple: #7041a5; --cust-purple-soft: #f0e9f8; --cust-ink: #242136; --cust-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .cust-form-page .cust-form-topbar, .cust-form-page .cust-form-card, .cust-form-page .cust-help-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .cust-form-page .cust-form-topbar { padding: 24px 28px; }
        .cust-form-page .cust-eyebrow { color: var(--cust-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .cust-form-page h1, .cust-form-page h5 { color: var(--cust-ink); }
        .cust-form-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .cust-form-page .cust-meta { color: var(--cust-muted); font-size: 13px; }
        .cust-form-page .cust-form-card { padding: 28px; }
        .cust-form-page .cust-section-title { align-items: center; display: flex; gap: 12px; }
        .cust-form-page .cust-section-number { align-items: center; background: var(--cust-purple-soft); border-radius: 10px; color: var(--cust-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; }
        .cust-form-page .form-label { color: #393349; font-size: 12px; font-weight: 700; margin-bottom: 8px; }
        .cust-form-page .form-control, .cust-form-page .form-select { border: 1px solid #e2dee9; border-radius: 9px; color: #3d384b; min-height: 45px; }
        .cust-form-page .form-control:focus, .cust-form-page .form-select:focus { border-color: var(--cust-purple); box-shadow: 0 0 0 .2rem rgba(112, 65, 165, .12); }
        .cust-form-page .field-hint { color: var(--cust-muted); font-size: 11px; margin-top: 7px; }
        .cust-form-page .cust-primary { background: var(--cust-purple); border: 0; color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .cust-form-page .cust-primary:hover { background: #5d318f; color: #fff; }
        .cust-form-page .cust-help-card { padding: 22px; }
        .cust-form-page .cust-help-icon { align-items: center; background: var(--cust-purple-soft); border-radius: 10px; color: var(--cust-purple); display: flex; height: 36px; justify-content: center; width: 36px; }
        @media (max-width: 767.98px) { .cust-form-page .cust-form-topbar, .cust-form-page .cust-form-card { padding: 20px; } }
    </style>
@endsection

@section('content')
    <div class="cust-form-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        <div class="cust-form-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div><div class="cust-eyebrow mb-2">CRM / Edit customer</div><h1 class="mb-2">Edit customer</h1><p class="cust-meta mb-0">Update the details for {{ $customer->customer_name }}.</p></div>
                <a href="{{ route('customers.show', $customer) }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">visibility</span>View customer</a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="cust-form-card">
                    <form action="{{ route('customers.update', $customer) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="cust-section-title mb-4"><span class="cust-section-number">01</span><div><h5 class="mb-1">Customer identity</h5><p class="cust-meta mb-0">Keep the customer identity and account type up to date.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="customer_code" class="form-label">Customer code <span class="text-danger">*</span></label>
                                <input id="customer_code" name="customer_code" type="text" maxlength="30" value="{{ old('customer_code', $customer->customer_code) }}" class="form-control @error('customer_code') is-invalid @enderror" required>
                                <div class="field-hint">A unique code used to reference this customer.</div>
                                @error('customer_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="customer_name" class="form-label">Customer name <span class="text-danger">*</span></label>
                                <input id="customer_name" name="customer_name" type="text" maxlength="150" value="{{ old('customer_name', $customer->customer_name) }}" class="form-control @error('customer_name') is-invalid @enderror" required>
                                <div class="field-hint">The registered or trading name of the customer.</div>
                                @error('customer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="customer_type" class="form-label">Customer type <span class="text-danger">*</span></label>
                                <select id="customer_type" name="customer_type" class="form-select @error('customer_type') is-invalid @enderror" required>
                                    @foreach (\App\Models\Customer::TYPES as $value => $label)
                                        <option value="{{ $value }}" @selected(old('customer_type', $customer->customer_type) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="field-hint">Choose how this customer is classified.</div>
                                @error('customer_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    @foreach (\App\Models\Customer::STATUSES as $value => $label)
                                        <option value="{{ $value }}" @selected(old('status', $customer->status) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="field-hint">Inactive customers are kept for records only.</div>
                                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top my-4"></div>

                        <div class="cust-section-title mb-4"><span class="cust-section-number">02</span><div><h5 class="mb-1">Contact details</h5><p class="cust-meta mb-0">How to reach the customer and who to talk to.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="contact_person" class="form-label">Contact person <span class="text-secondary fw-normal">(optional)</span></label>
                                <input id="contact_person" name="contact_person" type="text" maxlength="100" value="{{ old('contact_person', $customer->contact_person) }}" class="form-control @error('contact_person') is-invalid @enderror">
                                <div class="field-hint">Primary person handling this account.</div>
                                @error('contact_person') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                                <input id="phone" name="phone" type="tel" maxlength="20" value="{{ old('phone', $customer->phone) }}" class="form-control @error('phone') is-invalid @enderror" required>
                                <div class="field-hint">Include the country or area code.</div>
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email <span class="text-secondary fw-normal">(optional)</span></label>
                                <input id="email" name="email" type="email" maxlength="150" value="{{ old('email', $customer->email) }}" class="form-control @error('email') is-invalid @enderror">
                                <div class="field-hint">Used for order and invoice communication.</div>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="buyer_reference" class="form-label">Buyer reference <span class="text-danger">*</span></label>
                                <input id="buyer_reference" name="buyer_reference" type="text" maxlength="100" value="{{ old('buyer_reference', $customer->buyer_reference) }}" class="form-control @error('buyer_reference') is-invalid @enderror" required>
                                <div class="field-hint">The reference the buyer uses on their orders.</div>
                                @error('buyer_reference') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top my-4"></div>

                        <div class="cust-section-title mb-4"><span class="cust-section-number">03</span><div><h5 class="mb-1">Credit &amp; address</h5><p class="cust-meta mb-0">Set the credit allowance and billing location.</p></div></div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="credit_limit" class="form-label">Credit limit <span class="text-danger">*</span></label>
                                <input id="credit_limit" name="credit_limit" type="number" min="0" step="0.01" value="{{ old('credit_limit', $customer->credit_limit) }}" class="form-control @error('credit_limit') is-invalid @enderror" required>
                                <div class="field-hint">Maximum outstanding amount allowed for this customer.</div>
                                @error('credit_limit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                                <textarea id="address" name="address" rows="3" maxlength="255" class="form-control @error('address') is-invalid @enderror" required>{{ old('address', $customer->address) }}</textarea>
                                <div class="field-hint">Full address, up to 255 characters.</div>
                                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="border-top mt-4 pt-4 d-flex flex-wrap gap-2"><button type="submit" class="btn cust-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">save</span>Save changes</button><a href="{{ route('customers.index') }}" class="btn btn-outline-secondary mb-0">Cancel</a></div>
                    </form>
                </div>
            </div>
            <div class="col-xl-4"><div class="cust-help-card"><div class="d-flex gap-3 align-items-start"><div class="cust-help-icon"><span class="material-symbols-rounded">info</span></div><div><h5 class="mb-2">Editing this customer</h5><p class="cust-meta mb-0">Changing the customer code or buyer reference may affect existing orders and invoices. Review the details before saving.</p></div></div></div></div>
        </div>
    </div>
@endsection
