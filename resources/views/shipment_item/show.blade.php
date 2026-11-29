@extends('layout.master')

@section('head')
    <style>
        .so-view-page { --so-purple: #7041a5; --so-purple-soft: #f0e9f8; --so-ink: #242136; --so-muted: #747187; background: #f8f7fb; min-height: calc(100vh - 1rem); }
        .so-view-page .so-topbar, .so-view-page .so-card, .so-view-page .so-stat, .so-view-page .so-side-card { background: #fff; border: 1px solid #e9e6ef; border-radius: 16px; box-shadow: 0 8px 24px rgba(42, 29, 65, .04); }
        .so-view-page .so-topbar { padding: 24px 28px; }
        .so-view-page .so-eyebrow { color: var(--so-purple); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .so-view-page h1, .so-view-page h5, .so-view-page .so-value { color: var(--so-ink); }
        .so-view-page h1 { font-size: clamp(1.35rem, 2.5vw, 1.85rem); font-weight: 700; letter-spacing: -.03em; }
        .so-view-page .so-meta { color: var(--so-muted); font-size: 13px; }
        .so-view-page .so-primary { box-shadow: 0 5px 12px rgba(112, 65, 165, .2); }
        .so-view-page .so-section-title { align-items: center; display: flex; gap: 12px; }
        .so-view-page .so-section-icon { align-items: center; background: var(--so-purple-soft); border-radius: 10px; color: var(--so-purple); display: flex; font-size: 13px; font-weight: 700; height: 34px; justify-content: center; width: 34px; }
        .so-view-page .so-badge { border-radius: 999px; display: inline-block; font-size: 11px; font-weight: 700; padding: 5px 10px; white-space: nowrap; background: var(--so-purple-soft); color: var(--so-purple); }
        .so-view-page .so-side-card { padding: 22px; }
        .so-view-page .so-card { padding: 28px; }
        .so-view-page .so-field { border-bottom: 1px solid #f0edf4; padding: 0 0 18px; }
        .so-view-page .so-field-label { color: var(--so-muted); font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .so-view-page .so-field-value { color: var(--so-ink); font-size: 15px; font-weight: 700; }
        .so-view-page .so-side-icon { align-items: center; background: #fff3d9; border-radius: 10px; color: #966500; display: flex; height: 36px; justify-content: center; width: 36px; }
        @media (max-width: 767.98px) { .so-view-page .so-topbar, .so-view-page .so-card { padding: 20px; } }
    </style>
@endsection

@section('content')
@php
    $shipLabel = $shipment->shipment_no ?? ('#' . $shipment->id);
@endphp
    <div class="so-view-page container-fluid px-3 px-lg-4 py-4">
        @if (session('success'))
            <div class="alert alert-success text-white" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger text-white" role="alert">{{ session('error') }}</div>
        @endif

        <div class="so-topbar mb-4">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="so-eyebrow mb-2">Shipments / Item details</div>
                    <div class="d-flex align-items-center flex-wrap gap-2"><h1 class="mb-0">Shipment {{ $shipLabel }} · Item #{{ $item->id }}</h1><span class="so-badge">{{ number_format($item->shipped_qty) }} pcs</span></div>
                    <p class="so-meta mb-0 mt-2">Review the shipped item and its linked order details.</p>
                </div>
                <div class="d-flex flex-wrap gap-2"><a href="{{ route('shipments.show', $shipment) }}" class="btn btn-outline-dark mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">arrow_back</span>Back to shipment</a><a href="{{ route('shipments.items.edit', [$shipment, $item]) }}" class="btn so-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Edit item</a></div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="so-card">
                    <div class="so-section-title mb-4"><div class="so-section-icon"><span class="material-symbols-rounded">description</span></div><div><h5 class="mb-1">Item overview</h5><p class="so-meta mb-0">The current details of this shipment item.</p></div></div>
                    <div class="row g-4">
                        <div class="col-md-6"><div class="so-field"><div class="so-field-label mb-2">Shipment</div><div class="so-field-value">{{ $shipLabel }}</div></div></div>
                        <div class="col-md-6"><div class="so-field"><div class="so-field-label mb-2">Sales order</div><div class="so-field-value">{{ $item->salesOrderItem->salesOrder->order_no ?? '—' }}</div></div></div>
                        <div class="col-md-6"><div class="so-field"><div class="so-field-label mb-2">Sales order item</div><div class="so-field-value">#{{ $item->sales_order_item_id }}</div></div></div>
                        <div class="col-md-6"><div class="so-field"><div class="so-field-label mb-2">Product variant</div><div class="so-field-value">{{ $item->productVariant->sku ?? $item->productVariant->name ?? '#' . $item->product_variant_id }}</div><div class="so-meta mt-1">Variant ID: {{ $item->product_variant_id }}</div></div></div>
                        <div class="col-md-6"><div class="so-field"><div class="so-field-label mb-2">Shipped quantity</div><div class="so-field-value">{{ number_format($item->shipped_qty) }}</div><div class="so-meta mt-1">Quantity in this shipment</div></div></div>
                    </div>
                    <div class="border-top mt-4 pt-4 d-flex flex-wrap gap-2">
                        <a href="{{ route('shipments.items.edit', [$shipment, $item]) }}" class="btn so-primary mb-0"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">edit</span>Update item</a>
                        <form action="{{ route('shipments.items.destroy', [$shipment, $item]) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button type="submit" class="btn btn-outline-danger mb-0" onclick="return confirm('Delete this shipment item?')"><span class="material-symbols-rounded align-middle me-1" style="font-size: 17px;">delete</span>Delete</button></form>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="so-side-card">
                    <div class="d-flex gap-3 align-items-start"><div class="so-side-icon"><span class="material-symbols-rounded">history</span></div><div><h5 class="mb-2">Record history</h5><div class="so-meta">Created {{ $item->created_at?->format('M d, Y · h:i A') }}</div><div class="so-meta mt-1">Updated {{ $item->updated_at?->format('M d, Y · h:i A') }}</div></div></div>
                </div>
            </div>
        </div>
    </div>
@endsection