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
use Illuminate\Validation\ValidationException;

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
                $postedPaid = (float) CustomerPayment::query()
                    ->where('sales_order_id', $salesOrder->id)
                    ->where('status', 'posted')
                    ->sum('amount');
                $salesOrder->setAttribute(
                    'balance_due',
                    number_format(max(0, (float) $salesOrder->total_amount - $postedPaid), 2, '.', '')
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

        $payment = DB::transaction(function () use ($data, $request) {
            $order = SalesOrder::query()->lockForUpdate()->findOrFail($data['sales_order_id']);
            $due = $this->postedDueAmount($order);
            if ((float) $data['amount'] > $due + 0.00001) {
                throw ValidationException::withMessages([
                    'amount' => 'The payment amount cannot exceed the sales order balance due.',
                ]);
            }

            $payment = CustomerPayment::create([
                ...$data,
                'payment_no' => Str::random(20), // সাময়িক
                'status' => 'posted',
                'created_by' => $request->user()?->getAuthIdentifier() ?? auth()->id(),
            ]);

            $payment->update([
                'payment_no' => 'CPAY-'.str_pad($payment->id, 6, '0', STR_PAD_LEFT),
            ]);
            $this->recalculateSalesOrder($order);

            return $payment;
        }, 3);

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
        $data = $request->validate($this->rules());

        $customerPayment = DB::transaction(function () use ($customerPayment, $data): CustomerPayment {
            $payment = CustomerPayment::query()->lockForUpdate()->findOrFail($customerPayment->id);
            if ($payment->status === 'cancelled') {
                throw ValidationException::withMessages([
                    'status' => 'Cancelled payment cannot be edited.',
                ]);
            }

            $order = SalesOrder::query()->lockForUpdate()->findOrFail($payment->sales_order_id);
            $available = $this->postedDueAmount($order) + (float) $payment->amount;
            if ((float) $data['amount'] > $available + 0.00001) {
                throw ValidationException::withMessages([
                    'amount' => 'The payment amount cannot exceed the sales order balance due.',
                ]);
            }

            $payment->update($data);
            $this->recalculateSalesOrder($order);

            return $payment;
        }, 3);

        return response()->json([
            'message' => 'Payment updated successfully',
            'data' => $customerPayment->load(['salesOrder', 'creator:id,name']),
        ]);
    }

    public function cancel(CustomerPayment $customerPayment)
    {
        DB::transaction(function () use ($customerPayment): void {
            $payment = CustomerPayment::query()->lockForUpdate()->findOrFail($customerPayment->id);
            if ($payment->status === 'cancelled') {
                return;
            }

            $order = SalesOrder::query()->lockForUpdate()->findOrFail($payment->sales_order_id);
            $payment->update(['status' => 'cancelled']);
            $this->recalculateSalesOrder($order);
        }, 3);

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

    private function postedDueAmount(SalesOrder $order): float
    {
        $paid = (float) CustomerPayment::query()
            ->where('sales_order_id', $order->id)
            ->where('status', 'posted')
            ->sum('amount');

        return round(max(0, (float) $order->total_amount - $paid), 2);
    }

    private function recalculateSalesOrder(SalesOrder $order): void
    {
        $paid = (float) CustomerPayment::query()
            ->where('sales_order_id', $order->id)
            ->where('status', 'posted')
            ->sum('amount');
        $paid = round(min($paid, (float) $order->total_amount), 2);

        $order->update([
            'paid_amount' => $paid,
            'payment_status' => $paid >= (float) $order->total_amount
                ? 'paid'
                : ($paid > 0 ? 'partial' : 'unpaid'),
        ]);
    }
}
