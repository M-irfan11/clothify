@extends('layout.master')

@section('head')
    <style>
        .cust-page { --cust-purple: #7041a5; --cust-purple-soft: #f0e9f8; --cust-ink: #242136; --cust-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .cust-page .cust-topbar, .cust-page .cust-card, .cust-page .cust-stat { border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .cust-page .cust-topbar { background: #fff; padding: 24px 28px; }
        .cust-page .cust-eyebrow { color: var(--cust-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .cust-page h1, .cust-page h5, .cust-page .cust-value { color: var(--cust-ink); }
        .cust-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .cust-page .cust-meta { color: var(--cust-muted); font-size: 13px; }
        .cust-page .cust-status-pill { background: #fff3d9; border-radius: 999px; color: #966500; font-size: 11px; font-weight: 700; padding: 5px 10px; }
        .cust-page .cust-primary { background: var(--cust-purple); border: 0; color: #fff; box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .cust-page .cust-primary:hover { background: #5d318f; color: #fff; }
        .cust-page .cust-stat { background: #fff; min-height: 112px; padding: 18px 20px; }
        .cust-page .cust-stat-icon { align-items: center; background: var(--cust-purple-soft); border-radius: 11px; color: var(--cust-purple); display: flex; height: 38px; justify-content: center; width: 38px; }
        .cust-page .cust-label { color: var(--cust-muted); font-size: 11px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
        .cust-page .cust-value { font-size: 22px; font-weight: 700; }
        .cust-page .cust-card { background: #fff; overflow: hidden; }
        .cust-page .cust-card-header { align-items: center; border-bottom: 1px solid #eeeaf3; display: flex; justify-content: space-between; padding: 20px 24px; }
        .cust-page .cust-table-wrap { overflow-x: auto; }
        .cust-page .cust-table { min-width: 860px; }
        .cust-page .cust-table thead th { background: #fbfaff; border-bottom: 1px solid #eeeaf3; color: var(--cust-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; padding: 14px 20px; text-transform: uppercase; white-space: nowrap; }
        .cust-page .cust-table tbody td { border-bottom: 1px solid #f0edf4; color: #4f4a5d; font-size: 13px; padding: 16px 20px; vertical-align: middle; }
        .cust-page .cust-table tbody tr:last-child td { border-bottom: 0; }
        .cust-page .cust-table tbody tr:hover { background: #fcfaff; }
        .cust-page .cust-name { color: var(--cust-ink); font-weight: 700; }
        .cust-page .cust-code { color: var(--cust-muted); font-size: 11px; }
        .cust-page .cust-chip { background: #f4f1f8; border-radius: 7px; color: #5f5870; display: inline-block; font-size: 12px; padding: 6px 10px; }
        .cust-page .cust-badge { border-radius: 999px; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 11px; }
        .cust-page .cust-badge-active { background: #e3f6ea; color: #17803d; }
        .cust-page .cust-badge-inactive { background: #eeecf2; color: #6b667a; }
        .cust-page .cust-action { align-items: center; background: transparent; border: 1px solid #e5e0eb; border-radius: 8px; color: #5e566d; display: inline-flex; height: 31px; justify-content: center; padding: 0 9px; }
        .cust-page .cust-action:hover { background: var(--cust-purple-soft); color: var(--cust-purple); }
        .cust-page .cust-empty { color: var(--cust-muted); padding: 48px 20px !important; }
        @media (max-width: 767.98px) { .cust-page .cust-topbar { padding: 20px; } .cust-page .cust-card-header { align-items: flex-start; flex-direction: column; gap: 14px; } }
    </style>
@endsection

@section('content')
    <div class="cust-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif

        <div class="cust-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="cust-eyebrow mb-2">CRM</div>
                    <div class="d-flex align-items-center flex-wrap gap-2"><h1 class="mb-0">Customer Directory</h1><span class="cust-status-pill">Active workspace</span></div>
                    <p class="cust-meta mb-0 mt-2">Manage customer contacts, buyer references and credit details in one place.</p>
                </div>
                <a href="{{ route('customers.create') }}" class="btn cust-primary mb-0 px-3"><span class="material-symbols-rounded align-middle me-1" style="font-size: 18px;">add</span>Add customer</a>
            </div>
        </div>

        @php
            $customerCount = $customers->total();
            $activeCount = $customers->getCollection()->where('status', 'active')->count();
            $inactiveCount = $customers->getCollection()->count() - $activeCount;
            $creditTotal = $customers->getCollection()->sum('credit_limit');
        @endphp

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3"><div class="cust-stat d-flex align-items-center gap-3"><div class="cust-stat-icon"><span class="material-symbols-rounded">groups</span></div><div><div class="cust-label">Total customers</div><div class="cust-value">{{ number_format($customerCount) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="cust-stat d-flex align-items-center gap-3"><div class="cust-stat-icon"><span class="material-symbols-rounded">verified_user</span></div><div><div class="cust-label">Active on page</div><div class="cust-value">{{ number_format($activeCount) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="cust-stat d-flex align-items-center gap-3"><div class="cust-stat-icon"><span class="material-symbols-rounded">person_off</span></div><div><div class="cust-label">Inactive on page</div><div class="cust-value">{{ number_format($inactiveCount) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="cust-stat d-flex align-items-center gap-3"><div class="cust-stat-icon"><span class="material-symbols-rounded">account_balance_wallet</span></div><div><div class="cust-label">Credit limit on page</div><div class="cust-value">{{ number_format((float) $creditTotal, 2) }}</div></div></div></div>
        </div>

        <div class="cust-card">
            <div class="cust-card-header"><div><h5 class="mb-1">Customer list</h5><p class="cust-meta mb-0">{{ $customers->total() }} records in your customer directory</p></div><div class="cust-meta">Page {{ $customers->currentPage() }} of {{ $customers->lastPage() }}</div></div>
            <div class="cust-table-wrap">
                <table class="table cust-table align-items-center mb-0">
                    <thead><tr><th>Customer</th><th>Contact</th><th>Type</th><th>Credit limit</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                        @forelse ($customers as $customer)
                            <tr>
                                <td><a class="cust-name d-block" href="{{ route('customers.show', $customer) }}">{{ $customer->customer_name }}</a><span class="cust-code">{{ $customer->customer_code }}</span></td>
                                <td><span class="cust-name d-block">{{ $customer->contact_person ?: '—' }}</span><span class="cust-code">{{ $customer->phone }}</span></td>
                                <td><span class="cust-chip">{{ $customer->customer_type_label }}</span></td>
                                <td class="font-weight-bold">{{ number_format((float) $customer->credit_limit, 2) }}</td>
                                <td><span class="cust-badge {{ $customer->status === 'active' ? 'cust-badge-active' : 'cust-badge-inactive' }}">{{ $customer->status_label }}</span></td>
                                <td class="text-end text-nowrap"><a href="{{ route('customers.show', $customer) }}" class="cust-action me-1" title="View" aria-label="View customer"><span class="material-symbols-rounded" style="font-size: 17px;">visibility</span></a><a href="{{ route('customers.edit', $customer) }}" class="cust-action me-1" title="Edit" aria-label="Edit customer"><span class="material-symbols-rounded" style="font-size: 17px;">edit</span></a><form action="{{ route('customers.destroy', $customer) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button type="submit" class="cust-action" title="Delete" aria-label="Delete customer" onclick="return confirm('Delete this customer?')"><span class="material-symbols-rounded" style="font-size: 17px;">delete</span></button></form></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="cust-empty text-center">No customers found. Add your first customer to get started.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($customers->hasPages())<div class="border-top px-4 py-3">{{ $customers->links('pagination::bootstrap-5') }}</div>@endif
        </div>
    </div>
@endsection