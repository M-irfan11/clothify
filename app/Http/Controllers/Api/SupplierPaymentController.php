<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrder;
use App\Models\SupplierPayment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SupplierPaymentController extends Controller
{
    public function options(): JsonResponse
    {
        $purchaseOrders = PurchaseOrder::query()
            ->whereIn('status', ['approved', 'sent', 'partial_received', 'received'])
            ->with('supplier:id,company_name,supplier_code')
            ->orderByDesc('id')
            ->get(['id', 'po_no', 'supplier_id', 'total_amount', 'paid_amount', 'payment_status'])
            ->each(function (PurchaseOrder $purchaseOrder): void {
                $purchaseOrder->setAttribute(
                    'balance_due',
                    number_format((float) $purchaseOrder->total_amount - (float) $purchaseOrder->paid_amount, 2, '.', '')
                );
            });

        return response()->json(['purchase_orders' => $purchaseOrders]);
    }

    public function index(Request $request): JsonResponse
    {
        $payments = SupplierPayment::query()
            ->with(['purchaseOrder.supplier', 'creator'])
            ->when($request->filled('purchase_order_id'), fn ($query) => $query->where('purchase_order_id', $request->integer('purchase_order_id')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest('id')
            ->paginate(15);

        return response()->json($payments);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->rules());
        $userId = $request->user()?->getAuthIdentifier() ?? (app()->isLocal() ? 1 : abort(401));

        $payment = DB::transaction(function () use ($data, $userId): SupplierPayment {
            $purchaseOrder = PurchaseOrder::query()->lockForUpdate()->findOrFail($data['purchase_order_id']);
            $this->ensureOrderCanAccept($purchaseOrder, (float) $data['amount']);

            $payment = SupplierPayment::query()->create([
                ...$data,
                'payment_no' => 'TMP-'.str()->random(20),
                'status' => 'posted',
                'created_by' => $userId,
            ]);
            $payment->update(['payment_no' => 'SP-'.str_pad((string) $payment->id, 6, '0', STR_PAD_LEFT)]);

            $this->adjustOrderPaidAmount($purchaseOrder, (float) $data['amount']);

            return $payment;
        }, 3);

        return response()->json($payment->load(['purchaseOrder.supplier', 'creator']), 201);
    }

    public function show(SupplierPayment $supplierPayment): JsonResponse
    {
        return response()->json($supplierPayment->load(['purchaseOrder.supplier', 'creator']));
    }

    public function update(Request $request, SupplierPayment $supplierPayment): JsonResponse
    {
        $data = $request->validate($this->rules());

        $payment = DB::transaction(function () use ($data, $supplierPayment): SupplierPayment {
            $payment = SupplierPayment::query()->lockForUpdate()->findOrFail($supplierPayment->id);
            if ($payment->status !== 'posted') {
                throw ValidationException::withMessages(['status' => 'Cancelled payments cannot be edited.']);
            }

            $orderIds = collect([$payment->purchase_order_id, $data['purchase_order_id']])->unique()->sort()->values();
            $orders = PurchaseOrder::query()
                ->whereIn('id', $orderIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $oldOrder = $orders->get($payment->purchase_order_id);
            $newOrder = $orders->get($data['purchase_order_id']);

            if (! $newOrder || ! in_array($newOrder->status, ['approved', 'sent', 'partial_received', 'received'], true)) {
                throw ValidationException::withMessages(['purchase_order_id' => 'Choose an approved or received purchase order.']);
            }

            $availableAmount = (float) $newOrder->total_amount - (float) $newOrder->paid_amount;
            if ($oldOrder->is($newOrder)) {
                $availableAmount += (float) $payment->amount;
            }
            if ((float) $data['amount'] > $availableAmount + 0.00001) {
                throw ValidationException::withMessages([
                    'amount' => 'The payment amount cannot exceed the purchase order balance due.',
                ]);
            }

            if (! $oldOrder->is($newOrder)) {
                $this->adjustOrderPaidAmount($oldOrder, -(float) $payment->amount);
                $this->adjustOrderPaidAmount($newOrder, (float) $data['amount']);
            } else {
                $this->adjustOrderPaidAmount($newOrder, (float) $data['amount'] - (float) $payment->amount);
            }

            $payment->update($data);

            return $payment;
        }, 3);

        return response()->json($payment->load(['purchaseOrder.supplier', 'creator']));
    }

    public function destroy(SupplierPayment $supplierPayment): JsonResponse
    {
        DB::transaction(function () use ($supplierPayment): void {
            $payment = SupplierPayment::query()->lockForUpdate()->findOrFail($supplierPayment->id);
            if ($payment->status === 'cancelled') {
                return;
            }

            $purchaseOrder = PurchaseOrder::query()->lockForUpdate()->findOrFail($payment->purchase_order_id);
            $this->adjustOrderPaidAmount($purchaseOrder, -(float) $payment->amount);
            $payment->update(['status' => 'cancelled']);
        }, 3);

        return response()->json(['message' => 'Payment cancelled.']);
    }

    private function rules(): array
    {
        return [
            'purchase_order_id' => [
                'required',
                'integer',
                Rule::exists('purchase_orders', 'id')->whereIn('status', ['approved', 'sent', 'partial_received', 'received']),
            ],
            'amount' => ['required', 'numeric', 'gt:0'],
            'payment_date' => ['required', 'date'],
            'method' => ['required', Rule::in(SupplierPayment::METHODS)],
            'reference_no' => ['nullable', 'string', 'max:80'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ];
    }

    private function ensureOrderCanAccept(PurchaseOrder $purchaseOrder, float $amount): void
    {
        $balanceDue = (float) $purchaseOrder->total_amount - (float) $purchaseOrder->paid_amount;
        if (! in_array($purchaseOrder->status, ['approved', 'sent', 'partial_received', 'received'], true)) {
            throw ValidationException::withMessages(['purchase_order_id' => 'Only approved or received purchase orders can receive payments.']);
        }
        if ($amount > $balanceDue + 0.00001) {
            throw ValidationException::withMessages(['amount' => 'The payment amount cannot exceed the purchase order balance due.']);
        }
    }

    private function adjustOrderPaidAmount(PurchaseOrder $purchaseOrder, float $amountChange): void
    {
        $paidAmount = round((float) $purchaseOrder->paid_amount + $amountChange, 2);
        $paidAmount = max(0, min($paidAmount, (float) $purchaseOrder->total_amount));

        $purchaseOrder->update([
            'paid_amount' => $paidAmount,
            'payment_status' => $paidAmount >= (float) $purchaseOrder->total_amount
                ? 'paid'
                : ($paidAmount > 0 ? 'partial' : 'unpaid'),
        ]);
    }
}
