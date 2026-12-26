@extends('layout.master')

@section('head')
    <style>
        .inquiry-detail { background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .inquiry-detail .detail-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .inquiry-detail .detail-label { color: #747187; font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
        .inquiry-detail .detail-value { color: #242136; overflow-wrap: anywhere; }
        .inquiry-detail .detail-message { white-space: pre-wrap; }
    </style>
@endsection

@section('content')
    <main class="inquiry-detail container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger text-white" role="alert">{{ $errors->first() }}</div>
        @endif

        <a class="btn btn-link px-0 mb-3" href="{{ route('inquiries.index') }}">← All inquiries</a>
        <div class="row g-4">
            <section class="col-lg-8" aria-labelledby="inquiry-heading">
                <div class="detail-card p-4 p-lg-5">
                    <p class="detail-label mb-2">{{ ucfirst($inquiry->type) }} request · {{ $inquiry->created_at->format('M j, Y H:i') }}</p>
                    <h1 id="inquiry-heading" class="h3 mb-4">{{ $inquiry->inquiry_number }}</h1>
                    <h2 class="h6">Message</h2>
                    <p class="detail-value detail-message">{{ $inquiry->message }}</p>

                    @if ($inquiry->items->isNotEmpty())
                        <h2 class="h6 mt-4">Requested products</h2>
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead><tr><th>Product</th><th>Requested quantity</th></tr></thead>
                                <tbody>
                                    @foreach ($inquiry->items as $item)
                                        <tr><td>{{ $item->product_name }}<span class="d-block text-muted small">{{ $item->product_slug }}</span></td><td>{{ number_format($item->quantity) }}</td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </section>

            <aside class="col-lg-4" aria-label="Buyer details and inquiry actions">
                <section class="detail-card p-4 mb-4">
                    <h2 class="h5 mb-4">Buyer details</h2>
                    <p class="detail-label mb-1">Name</p><p class="detail-value">{{ $inquiry->name }}</p>
                    <p class="detail-label mb-1">Company</p><p class="detail-value">{{ $inquiry->company_name ?: 'Not provided' }}</p>
                    <p class="detail-label mb-1">Email</p><p><a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a></p>
                    <p class="detail-label mb-1">Phone</p><p class="detail-value">{{ $inquiry->phone ?: 'Not provided' }}</p>
                    <p class="detail-label mb-1">Country</p><p class="detail-value mb-0">{{ $inquiry->country ?: 'Not provided' }}</p>
                </section>

                <section class="detail-card p-4">
                    <h2 class="h5 mb-3">Manage inquiry</h2>
                    <form method="POST" action="{{ route('inquiries.status.update', $inquiry) }}">
                        @csrf
                        @method('PATCH')
                        <label class="form-label" for="status">Status</label>
                        <select class="form-select mb-3" id="status" name="status" required>
                            @foreach (\App\Models\Inquiry::STATUSES as $status => $label)
                                <option value="{{ $status }}" @selected(old('status', $inquiry->status) === $status)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-primary mb-0" type="submit">Update status</button>
                    </form>
                    @if ($inquiry->handledBy)
                        <p class="text-muted small mt-3 mb-0">Last handled by {{ $inquiry->handledBy->name }}</p>
                    @endif
                    @if ($inquiry->attachment_path)
                        <a class="btn btn-outline-secondary w-100 mt-3 mb-0" href="{{ route('inquiries.attachment', $inquiry) }}">Download buyer attachment</a>
                    @endif
                </section>
            </aside>
        </div>
    </main>
@endsection
