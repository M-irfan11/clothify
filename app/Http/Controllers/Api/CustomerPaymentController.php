<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CustomerPayment;
use App\Models\SalesOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CustomerPaymentController extends Controller
{
    public function options(): JsonResponse
    {
        $salesOrders = SalesOrder::query()
            ->where('status', '!=', 'cancelled')
            ->with('customer:id,customer_name')
            ->orderByDesc('id')
            ->get(['id', 'order_no', 'customer_id', 'total_amount', 'paid_amount', 'payment_status'])
            ->each(function (SalesOrder $salesOrder): void {
                $salesOrder->setAttribute(
                    'balance_due',
                    number_format((float) $salesOrder->total_amount - (float) $salesOrder->paid_amount, 2, '.', '')
                );
            });

        return response()->json(['sales_orders' => $salesOrders]);
    }

    public function index(Request $request)
    {
        $payments = CustomerPayment::with(['salesOrder', 'creator:id,name'])
            ->when($request->sales_order_id, fn ($q, $id) => $q->where('sales_order_id', $id))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->search, function ($q, $search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('payment_no', 'like', "%{$search}%")
                        ->orWhere('reference_no', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(10);

        return response()->json($payments);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'sales_order_id' => ['required', 'exists:sales_orders,id'],
            ...$this->rules(),
        ]);

        $payment = DB::transaction(function () use ($data) {
            $payment = CustomerPayment::create([
                ...$data,
                'payment_no' => Str::random(20), // সাময়িক
                'status' => 'posted',
                'created_by' => auth()->id(),
            ]);

            $payment->update([
                'payment_no' => 'CPAY-'.str_pad($payment->id, 6, '0', STR_PAD_LEFT),
            ]);

            return $payment;
        });

        return response()->json([
            'message' => 'Payment created successfully',
            'data' => $payment->load(['salesOrder', 'creator:id,name']),
        ], 201);
    }

    public function show(CustomerPayment $customerPayment)
    {
        return response()->json(
            $customerPayment->load(['salesOrder', 'creator:id,name'])
        );
    }

    public function update(Request $request, CustomerPayment $customerPayment)
    {
        if ($customerPayment->status === 'cancelled') {
            return response()->json(['message' => 'Cancelled payment cannot be edited'], 422);
        }

        $customerPayment->update($request->validate($this->rules()));

        return response()->json([
            'message' => 'Payment updated successfully',
            'data' => $customerPayment->load(['salesOrder', 'creator:id,name']),
        ]);
    }

    public function cancel(CustomerPayment $customerPayment)
    {
        if ($customerPayment->status === 'cancelled') {
            return response()->json(['message' => 'Payment is already cancelled'], 422);
        }

        $customerPayment->update(['status' => 'cancelled']);

        return response()->json([
            'message' => 'Payment cancelled successfully',
            'data' => $customerPayment,
        ]);
    }

    private function rules(): array
    {
        return [
            'amount' => ['required', 'numeric', 'decimal:0,2', 'gt:0'],
            'payment_date' => ['required', 'date'],
            'method' => ['required', Rule::in(CustomerPayment::METHODS)],
            'reference_no' => ['nullable', 'string', 'max:80'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ];
    }
}
