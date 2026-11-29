@extends('layout.master')

@section('head')
    <style>
        .so-page { --so-purple: #7041a5; --so-purple-soft: #f0e9f8; --so-ink: #242136; --so-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .so-page .so-topbar, .so-page .so-card, .so-page .so-stat, .so-page .so-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .so-page .so-topbar { padding: 24px 28px; }
        .so-page .so-eyebrow { color: var(--so-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .so-page h1, .so-page h5, .so-page .so-value { color: var(--so-ink); }
        .so-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .so-page .so-meta { color: var(--so-muted); font-size: 13px; }
        .so-page .so-primary { box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .so-page .so-section-title { align-items: center; display: flex; gap: 12px; }
        .so-page .so-section-icon { align-items: center; background: var(--so-purple-soft); border-radius: 10px; color: var(--so-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; }
        .so-page .so-badge { border-radius: 999px; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; }
        .so-page .sh-status-draft { background: #eceaf1; color: #5e566d; }
        .so-page .sh-status-dispatched { background: #e3f0ff; color: #1f5fa8; }
        .so-page .sh-status-in_transit { background: #fff3d9; color: #966500; }
        .so-page .sh-status-delivered { background: #d4f1df; color: #146c3c; }
        .so-page .sh-status-cancelled { background: #fde4e4; color: #b42318; }
        .so-page .so-stat { min-height: 112px; padding: 18px 20px; }
        .so-page .so-stat-icon { align-items: center; background: var(--so-purple-soft); border-radius: 11px; color: var(--so-purple); display: flex; height: 38px; justify-content: center; width: 38px; }
        .so-page .so-label { color: var(--so-muted); font-size: 11px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
        .so-page .so-value { font-size: 22px; font-weight: 700; }
        .so-page .so-card { overflow: hidden; }
        .so-page .so-card-header { align-items: center; border-bottom: 1px solid #eeeaf3; display: flex; justify-content: space-between; padding: 20px 24px; gap: 14px; flex-wrap: wrap; }
        .so-page .so-table-wrap { overflow-x: auto; }
        .so-page .so-table { min-width: 980px; }
        .so-page .so-table thead th { background: #fbfaff; border-bottom: 1px solid #eeeaf3; color: var(--so-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; padding: 14px 20px; text-transform: uppercase; white-space: nowrap; }
        .so-page .so-table tbody td { border-bottom: 1px solid #f0edf4; color: #4f4a5d; font-size: 13px; padding: 16px 20px; vertical-align: middle; }
        .so-page .so-table tbody tr:last-child td { border-bottom: 0; }
        .so-page .so-table tbody tr:hover { background: #fcfaff; }
        .so-page .so-name { color: var(--so-ink); font-weight: 700; }
        .so-page .so-sub { color: var(--so-muted); font-size: 11px; }
        .so-page .so-action { align-items: center; background: transparent; border: 1px solid #e5e0eb; border-radius: 8px; color: #5e566d; display: inline-flex; height: 31px; justify-content: center; padding: 0 9px; }
        .so-page .so-action:hover { background: var(--so-purple-soft); color: var(--so-purple); }
        .so-page .so-empty { color: var(--so-muted); padding: 48px 20px !important; }
        .so-page .form-select { border: 1px solid #e2dee9; border-radius: 9px; min-height: 40px; }
        @media (max-width: 767.98px) { .so-page .so-topbar { padding: 20px; } }
    </style>
@endsection

@section('content')
    <div class="so-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif

        <div class="so-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="so-eyebrow mb-2">Sales</div>
                    <h1 class="mb-0">Shipments</h1>
                    <p class="so-meta mb-0 mt-2">Track outgoing shipments, carriers and delivery progress in one place.</p>
                </div>
                <a href="{{ route('shipments.create') }}" class="btn so-primary mb-0 px-3"><span class="material-symbols-rounded align-middle me-1" style="font-size: 18px;">add</span>New shipment</a>
            </div>
        </div>

        @php
            $shipmentCount = $shipments->total();
            $col           = $shipments->getCollection();
            $draftCount    = $col->where('status', 'draft')->count();
            $transitCount  = $col->whereIn('status', ['dispatched', 'in_transit'])->count();
            $deliveredCount = $col->where('status', 'delivered')->count();
        @endphp

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3"><div class="so-stat d-flex align-items-center gap-3"><div class="so-stat-icon"><span class="material-symbols-rounded">local_shipping</span></div><div><div class="so-label">Total shipments</div><div class="so-value">{{ number_format($shipmentCount) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="so-stat d-flex align-items-center gap-3"><div class="so-stat-icon"><span class="material-symbols-rounded">edit_note</span></div><div><div class="so-label">Draft (page)</div><div class="so-value">{{ number_format($draftCount) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="so-stat d-flex align-items-center gap-3"><div class="so-stat-icon"><span class="material-symbols-rounded">route</span></div><div><div class="so-label">On the way (page)</div><div class="so-value">{{ number_format($transitCount) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="so-stat d-flex align-items-center gap-3"><div class="so-stat-icon"><span class="material-symbols-rounded">inventory</span></div><div><div class="so-label">Delivered (page)</div><div class="so-value">{{ number_format($deliveredCount) }}</div></div></div></div>
        </div>

        <div class="so-card">
            <div class="so-card-header">
                <div><h5 class="mb-1">Shipment list</h5><p class="so-meta mb-0">{{ $shipments->total() }} records found · Page {{ $shipments->currentPage() }} of {{ $shipments->lastPage() }}</p></div>
                <form action="{{ route('shipments.index') }}" method="GET" class="d-flex align-items-center gap-2">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Filter by status">
                        <option value="">All statuses</option>
                        @foreach (\App\Models\Shipment::STATUSES as $s)
                            <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                        @endforeach
                    </select>
                    @if (request('status'))<a href="{{ route('shipments.index') }}" class="so-action" title="Clear filter" aria-label="Clear filter"><span class="material-symbols-rounded" style="font-size: 17px;">close</span></a>@endif
                </form>
            </div>
            <div class="so-table-wrap">
                <table class="table so-table align-items-center mb-0">
                    <thead><tr><th>Shipment</th><th>Sales order</th><th>Carrier</th><th>Dates</th><th>Status</th><th>Created by</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                        @forelse ($shipments as $shipment)
                            <tr>
                                <td><a class="so-name d-block" href="{{ route('shipments.show', $shipment) }}">{{ $shipment->shipment_no }}</a><span class="so-sub">Tracking: {{ $shipment->tracking_no ?? '—' }}</span></td>
                                <td>
                                    @if ($shipment->salesOrder)
                                        <a class="so-name d-block" href="{{ route('sales_orders.show', $shipment->salesOrder) }}">{{ $shipment->salesOrder->order_no }}</a>
                                        <span class="so-sub">{{ $shipment->salesOrder->customer->name ?? $shipment->salesOrder->customer->company_name ?? '#'.$shipment->salesOrder->customer_id }}</span>
                                    @else
                                        <span class="so-name">#{{ $shipment->sales_order_id }}</span>
                                    @endif
                                </td>
                                <td>{{ $shipment->carrier_name ?? '—' }}</td>
                                <td>{{ $shipment->shipment_date?->format('d M Y') }}<span class="so-sub d-block">Expected {{ $shipment->expected_delivery_date?->format('d M Y') ?? '—' }}</span></td>
                                <td><span class="so-badge sh-status-{{ $shipment->status }}">{{ ucfirst(str_replace('_', ' ', $shipment->status)) }}</span></td>
                                <td>{{ $shipment->creator->name ?? 'User #'.$shipment->created_by }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('shipments.show', $shipment) }}" class="so-action me-1" title="View" aria-label="View shipment"><span class="material-symbols-rounded" style="font-size: 17px;">visibility</span></a>
                                    <a href="{{ route('shipments.edit', $shipment) }}" class="so-action me-1" title="Edit" aria-label="Edit shipment"><span class="material-symbols-rounded" style="font-size: 17px;">edit</span></a>
                                    <form action="{{ route('shipments.destroy', $shipment) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button type="submit" class="so-action" title="Delete" aria-label="Delete shipment" onclick="return confirm('Delete this shipment?')"><span class="material-symbols-rounded" style="font-size: 17px;">delete</span></button></form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="so-empty text-center">No shipments found. Create your first shipment to get started.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($shipments->hasPages())<div class="border-top px-4 py-3">{{ $shipments->links('pagination::bootstrap-5') }}</div>@endif
        </div>
    </div>
@endsection