@extends('layout.master')

@section('head')
    <style>
        .inquiry-page { background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .inquiry-page .inquiry-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); overflow: hidden; }
        .inquiry-page .inquiry-heading { color: #242136; font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .inquiry-page .inquiry-muted { color: #747187; font-size: 13px; }
        .inquiry-page .inquiry-table { min-width: 760px; }
        .inquiry-page .inquiry-table thead th { background: #fbfaff; color: #747187; font-size: 10px; letter-spacing: .08em; text-transform: uppercase; }
        .inquiry-page .inquiry-table td, .inquiry-page .inquiry-table th { padding: 14px 18px; vertical-align: middle; }
        .inquiry-page .inquiry-table tbody td { border-bottom: 1px solid #f0edf4; color: #4f4a5d; font-size: 13px; }
        .inquiry-page .inquiry-table tbody tr:last-child td { border-bottom: 0; }
        .inquiry-page .inquiry-status { background: #f0edf4; border-radius: 999px; color: #514966; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; }
        @media (max-width: 767.98px) { .inquiry-page .inquiry-card-header { align-items: flex-start !important; flex-direction: column; gap: .75rem; } }
    </style>
@endsection

@section('content')
    <main class="inquiry-page container-fluid px-3 px-lg-4 py-4">
        <header class="mb-4">
            <p class="text-uppercase fw-bold mb-2" style="color:#7041a5;font-size:11px;letter-spacing:.12em">Website</p>
            <h1 class="inquiry-heading mb-1">Buyer inquiries</h1>
            <p class="inquiry-muted mb-0">Review quote requests and contact messages submitted on the public website.</p>
        </header>

        <section class="inquiry-card" aria-labelledby="inquiry-list-heading">
            <div class="inquiry-card-header border-bottom d-flex align-items-center justify-content-between p-4">
                <div>
                    <h2 id="inquiry-list-heading" class="h5 mb-1">All inquiries</h2>
                    <p class="inquiry-muted mb-0">{{ $inquiries->total() }} records</p>
                </div>
                <span class="inquiry-muted">Page {{ $inquiries->currentPage() }} of {{ $inquiries->lastPage() }}</span>
            </div>
            <div class="table-responsive">
                <table class="table inquiry-table align-items-center mb-0">
                    <thead>
                        <tr><th>Reference</th><th>Buyer</th><th>Type</th><th>Received</th><th>Status</th><th class="text-end">Action</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($inquiries as $inquiry)
                            <tr>
                                <td class="fw-semibold">{{ $inquiry->inquiry_number }}</td>
                                <td>{{ $inquiry->name }}<span class="d-block inquiry-muted">{{ $inquiry->company_name ?: $inquiry->email }}</span></td>
                                <td>{{ ucfirst($inquiry->type) }}</td>
                                <td>{{ $inquiry->created_at->format('M j, Y H:i') }}</td>
                                <td><span class="inquiry-status">{{ \App\Models\Inquiry::STATUSES[$inquiry->status] ?? ucfirst($inquiry->status) }}</span></td>
                                <td class="text-end"><a class="btn btn-sm btn-outline-primary mb-0" href="{{ route('inquiries.show', $inquiry) }}">Review</a></td>
                            </tr>
                        @empty
                            <tr><td class="text-center py-5 inquiry-muted" colspan="6">No buyer inquiries have been received yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($inquiries->hasPages())
                <div class="border-top px-4 py-3">{{ $inquiries->links('pagination::bootstrap-5') }}</div>
            @endif
        </section>
    </main>
@endsection
