<?php

namespace App\Http\Controllers;

use App\Models\SalesOrder;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShipmentController extends Controller
{
    public function index(Request $request)
    {
        $shipments = Shipment::with(['salesOrder.customer', 'creator'])
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('shipment.index', compact('shipments'));
    }

    public function create()
    {
        $salesOrders = SalesOrder::with('customer')->latest()->get();

        return view('shipment.create', compact('salesOrders'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'sales_order_id' => ['required', 'exists:sales_orders,id'],
            'carrier_name' => ['nullable', 'string', 'max:100'],
            'tracking_no' => ['nullable', 'string', 'max:80'],
            'shipment_date' => ['required', 'date'],
            'expected_delivery_date' => ['nullable', 'date', 'after_or_equal:shipment_date'],
            'status' => ['required', Rule::in(Shipment::STATUSES)],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $data['shipment_no'] = $this->generateShipmentNo();
        $data['created_by'] = auth()->id();

        Shipment::create($data);

        return redirect()->route('shipments.index')->with('success', 'Shipment created successfully.');
    }

    public function show(Shipment $shipment)
    {
        $shipment->load(['salesOrder.customer', 'creator']);

        return view('shipment.show', compact('shipment'));
    }

    public function edit(Shipment $shipment)
    {
        $salesOrders = SalesOrder::with('customer')->latest()->get();

        return view('shipment.edit', compact('shipment', 'salesOrders'));
    }

    public function update(Request $request, Shipment $shipment)
    {
        $data = $request->validate([
            'sales_order_id' => ['required', 'exists:sales_orders,id'],
            'carrier_name' => ['nullable', 'string', 'max:100'],
            'tracking_no' => ['nullable', 'string', 'max:80'],
            'shipment_date' => ['required', 'date'],
            'expected_delivery_date' => ['nullable', 'date', 'after_or_equal:shipment_date'],
            'delivered_date' => ['nullable', 'date'],
            'status' => ['required', Rule::in(Shipment::STATUSES)],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $shipment->update($data);

        return redirect()->route('shipments.index')->with('success', 'Shipment updated successfully.');
    }

    public function destroy(Shipment $shipment)
    {
        $shipment->delete();

        return redirect()->route('shipments.index')->with('success', 'Shipment deleted successfully.');
    }

    private function generateShipmentNo(): string
    {
        $prefix = 'SHP-'.now()->format('Ymd').'-';
        $lastNumber = Shipment::where('shipment_no', 'like', "{$prefix}%")
            ->orderByDesc('shipment_no')
            ->value('shipment_no');
        $sequence = $lastNumber ? ((int) substr($lastNumber, -4)) + 1 : 1;

        return $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }
}
