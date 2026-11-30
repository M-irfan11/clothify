@extends('layout.master')

@section('head')
    <style>
        .so-select-page { --so-purple: #7041a5; --so-purple-soft: #f0e9f8; --so-ink: #242136; --so-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .so-select-page .so-topbar, .so-select-page .so-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .so-select-page .so-topbar { padding: 24px 28px; }
        .so-select-page .so-card { padding: 28px; }
        .so-select-page .so-eyebrow { color: var(--so-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .so-select-page h1, .so-select-page h5 { color: var(--so-ink); }
        .so-select-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .so-select-page .so-meta { color: var(--so-muted); font-size: 13px; }
        .so-select-page .form-label { color: #393349; font-size: 12px; font-weight: 700; margin-bottom: 8px; }
        .so-select-page .form-select { border: 1px solid #e2dee9; border-radius: 9px; min-height: 45px; }
        .so-select-page .form-select:focus { border-color: var(--so-purple); box-shadow: 0 0 0 .2rem rgba(112, 65, 165, .12); }
        .so-select-page .so-primary { box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        @media (max-width: 767.98px) { .so-select-page .so-topbar, .so-select-page .so-card { padding: 20px; } }
    </style>
@endsection

@section('content')
    <div class="so-select-page container-fluid px-3 px-lg-4 py-4">
        <div class="so-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="so-eyebrow mb-2">Shipments / New item</div>
                    <h1 class="mb-2">Choose a shipment</h1>
                    <p class="so-meta mb-0">Select the shipment where you want to add an item.</p>
                </div>
                <a href="{{ route('shipment_items.index') }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">arrow_back</span>Back to shipment items</a>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-xl-7 col-lg-9">
                <div class="so-card">
                    <h5 class="mb-2">Shipment selection</h5>
                    <p class="so-meta mb-4">The next screen will show only sales order items belonging to the selected shipment.</p>

                    @if ($shipments->isEmpty())
                        <div class="alert alert-info mb-0">No shipments found. Create a shipment first.</div>
                    @else
                        <form action="{{ route('shipment_items.create') }}" method="GET">
                            <label for="shipment_id" class="form-label">Shipment <span class="text-danger">*</span></label>
                            <select id="shipment_id" name="shipment_id" class="form-select" required>
                                <option value="">Select shipment</option>
                                @foreach ($shipments as $shipment)
                                    <option value="{{ $shipment->id }}">{{ $shipment->shipment_no }} — {{ $shipment->salesOrder->order_no ?? 'Sales order #' . $shipment->sales_order_id }}</option>
                                @endforeach
                            </select>
                            <div class="border-top mt-4 pt-4 d-flex flex-wrap gap-2">
                                <button type="submit" class="btn so-primary">Continue to item form</button>
                                <a href="{{ route('shipment_items.index') }}" class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection
