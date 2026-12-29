<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CustomerPayment;
use App\Models\PaymentTransaction;
use App\Models\SalesOrder;
use App\Services\SslCommerzService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class SslCommerzPaymentController extends Controller
{
    public function __construct(private readonly SslCommerzService $sslCommerz) {}

    public function createPaymentLink(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'decimal:0,2', 'gt:0'],
        ]);

        $amount = round((float) $validated['amount'], 2);

        $transaction = DB::transaction(function () use ($id, $amount, $request): PaymentTransaction {
            $order = SalesOrder::query()->lockForUpdate()->findOrFail($id);

            if ($order->status === 'cancelled') {
                throw ValidationException::withMessages([
                    'sales_order_id' => 'A cancelled sales order cannot receive a payment.',
                ]);
            }

            $due = $this->postedDueAmount($order);
            if ($amount > $due + 0.00001) {
                throw ValidationException::withMessages([
                    'amount' => 'The payment amount cannot exceed the sales order balance due.',
                ]);
            }

            $minAmount = (float) config('sslcommerz.min_amount');
            $maxAmount = (float) config('sslcommerz.max_amount');
            if ($amount < $minAmount || $amount > $maxAmount) {
                throw ValidationException::withMessages([
                    'amount' => "The gateway amount must be between {$minAmount} and {$maxAmount}.",
                ]);
            }

            return PaymentTransaction::query()->create([
                'sales_order_id' => $order->id,
                'tran_id' => 'SCX-'.$this->randomHex(24),
                'link_token' => $this->randomHex(32),
                'amount' => $amount,
                'currency' => 'BDT',
                'status' => 'initiated',
                'created_by' => $request->user()->getAuthIdentifier(),
            ]);
        }, 3);

        return response()->json([
            'message' => 'Payment link created.',
            'data' => [
                'link_token' => $transaction->link_token,
                'pay_url' => rtrim((string) env('FRONTEND_URL', env('VUE_FRONTEND_URL', 'http://localhost:8081')), '/')
                   .'/pay/'.$transaction->link_token,
                'amount' => $transaction->amount,
                'currency' => $transaction->currency,
                'status' => $transaction->status,
            ],
        ], 201);
    }

    public function showPublicLink(string $token): JsonResponse
    {
        $transaction = PaymentTransaction::query()
            ->where('link_token', $token)
            ->with('salesOrder.customer:id,customer_name')
            ->firstOrFail();

        $order = $transaction->salesOrder;

        return response()->json([
            'order_no' => $order->order_no,
            'amount' => $transaction->amount,
            'currency' => $transaction->currency,
            'status' => $transaction->status,
        ]);
    }

    public function initiate(string $token): JsonResponse
    {
        $gatewayPageUrl = null;

        $transaction = DB::transaction(function () use ($token, &$gatewayPageUrl): PaymentTransaction {
            $transaction = PaymentTransaction::query()
                ->where('link_token', $token)
                ->lockForUpdate()
                ->firstOrFail();
            $order = SalesOrder::query()->lockForUpdate()->findOrFail($transaction->sales_order_id);

            if ($transaction->status === 'success') {
                throw ValidationException::withMessages([
                    'payment' => 'This payment link has already been paid.',
                ]);
            }
            if (in_array($transaction->status, ['cancelled', 'risk_hold', 'failed'], true)) {
                throw ValidationException::withMessages([
                    'payment' => 'This payment link is no longer payable.',
                ]);
            }

            $amount = (float) $transaction->amount;
            $due = $this->postedDueAmount($order);
            if ($amount > $due + 0.00001) {
                throw ValidationException::withMessages([
                    'payment' => 'The payment amount exceeds the current sales order balance due.',
                ]);
            }
            if ($amount < (float) config('sslcommerz.min_amount') || $amount > (float) config('sslcommerz.max_amount')) {
                throw ValidationException::withMessages([
                    'payment' => 'The payment amount is outside the configured gateway limits.',
                ]);
            }

            $appUrl = rtrim((string) config('app.url'), '/');
            $frontUrl = rtrim((string) env('FRONTEND_URL', env('VUE_FRONTEND_URL', 'http://localhost:8081')), '/');

            $session = $this->sslCommerz->createSession([
                'total_amount' => number_format($amount, 2, '.', ''),
                'currency' => $transaction->currency,
                'tran_id' => $transaction->tran_id,
                'success_url' => $appUrl.'/api/payment/success',
                'fail_url' => $appUrl.'/api/payment/fail',
                'cancel_url' => $appUrl.'/api/payment/cancel',
                'ipn_url' => $appUrl.'/api/payment/ipn',
                'cus_name' => $order->customer?->customer_name ?? 'Buyer',
                'cus_email' => $order->customer?->email ?: 'buyer@example.invalid',
                'cus_phone' => $order->customer?->phone ?: '00000000000',
                'cus_add1' => $order->shipping_address,
                'cus_city' => 'Dhaka',
                'cus_country' => 'Bangladesh',
                'cus_postcode' => '1000',
                'ship_name' => $order->customer?->customer_name ?? 'Buyer',
                'ship_add1' => $order->shipping_address,
                'ship_city' => 'Dhaka',
                'ship_country' => 'Bangladesh',
                'shipping_method' => 'NO',
                'product_name' => 'Sales Order '.$order->order_no,
                'product_category' => 'Goods',
                'product_profile' => 'general',
                'value_a' => $frontUrl,
                'value_b' => $transaction->link_token,
            ]);

            $gatewayPageUrl = $session['GatewayPageURL'];
            $transaction->update([
                'gateway_response' => array_merge(
                    (array) $transaction->gateway_response,
                    ['session_status' => $session['status'] ?? null]
                ),
            ]);

            return $transaction;
        }, 3);

        return response()->json([
            'gateway_url' => $gatewayPageUrl,
            'tran_id' => $transaction->tran_id,
        ]);
    }

    public function success(Request $request): RedirectResponse
    {
        $tranId = (string) $request->input('tran_id', '');
        $valId = (string) $request->input('val_id', '');
        $transaction = $tranId !== '' ? PaymentTransaction::query()->where('tran_id', $tranId)->first() : null;

        if (! $transaction || $valId === '') {
            return $this->redirectResult('failed', $transaction?->link_token);
        }

        try {
            $validated = $this->sslCommerz->validatePayment($valId);
            $this->postValidatedPayment($transaction, $validated);
        } catch (RuntimeException) {
            $this->markTransaction($transaction, 'failed', ['validation_error' => true]);
        }

        $transaction->refresh();

        return $this->redirectResult(
            $transaction->status === 'success'
                ? 'success'
                : ($transaction->status === 'risk_hold' ? 'risk_hold' : 'failed'),
            $transaction->link_token
        );
    }

    public function fail(Request $request): RedirectResponse
    {
        $transaction = $this->findTransactionFromCallback($request);

        if ($transaction) {
            DB::transaction(function () use ($transaction): void {
                $locked = PaymentTransaction::query()->lockForUpdate()->findOrFail($transaction->id);
                if (! in_array($locked->status, ['success', 'risk_hold'], true)) {
                    $locked->update([
                        'status' => 'failed',
                        'gateway_response' => $this->callbackResponse($transaction, 'failed'),
                    ]);
                }
            }, 3);
        }

        return $this->redirectResult('failed', $transaction?->link_token);
    }

    public function cancel(Request $request): RedirectResponse
    {
        $transaction = $this->findTransactionFromCallback($request);

        if ($transaction) {
            DB::transaction(function () use ($transaction): void {
                $locked = PaymentTransaction::query()->lockForUpdate()->findOrFail($transaction->id);
                if (! in_array($locked->status, ['success', 'risk_hold'], true)) {
                    $locked->update([
                        'status' => 'cancelled',
                        'gateway_response' => $this->callbackResponse($transaction, 'cancelled'),
                    ]);
                }
            }, 3);
        }

        return $this->redirectResult('cancelled', $transaction?->link_token);
    }

    public function ipn(Request $request): JsonResponse
    {
        $tranId = (string) $request->input('tran_id', '');
        $valId = (string) $request->input('val_id', '');
        $transaction = $tranId !== '' ? PaymentTransaction::query()->where('tran_id', $tranId)->first() : null;

        if (! $transaction || $valId === '') {
            return response()->json(['status' => 'failed'], 422);
        }

        try {
            $validated = $this->sslCommerz->validatePayment($valId);
            $this->postValidatedPayment($transaction, $validated);

            return response()->json(['status' => $transaction->fresh()->status]);
        } catch (RuntimeException) {
            $this->markTransaction($transaction, 'failed', ['validation_error' => true]);

            return response()->json(['status' => 'failed'], 422);
        }
    }

    private function postValidatedPayment(PaymentTransaction $transaction, array $validated): void
    {
        $validatedStatus = strtoupper((string) ($validated['status'] ?? ''));
        if (! in_array($validatedStatus, ['VALID', 'VALIDATED'], true)) {
            $this->markTransaction($transaction, 'failed', $validated);

            return;
        }

        $validatedTranId = (string) ($validated['tran_id'] ?? '');
        if (! hash_equals($transaction->tran_id, $validatedTranId)) {
            $this->markTransaction($transaction, 'failed', $validated);

            return;
        }

        $validatedAmount = (float) ($validated['currency_amount'] ?? $validated['amount'] ?? 0);
        $validatedCurrency = strtoupper((string) ($validated['currency'] ?? $transaction->currency));
        if (abs($validatedAmount - (float) $transaction->amount) > 0.00001
            || $validatedCurrency !== strtoupper($transaction->currency)) {
            $this->markTransaction($transaction, 'failed', $validated);

            return;
        }

        DB::transaction(function () use ($transaction, $validated): void {
            $locked = PaymentTransaction::query()->lockForUpdate()->findOrFail($transaction->id);

            if ($locked->status === 'success' || $locked->customer_payment_id !== null) {
                return;
            }

            $locked->update([
                'val_id' => $validated['val_id'] ?? $locked->val_id,
                'bank_tran_id' => $validated['bank_tran_id'] ?? $locked->bank_tran_id,
                'card_type' => $validated['card_type'] ?? $locked->card_type,
                'gateway_response' => $validated,
            ]);

            if ((string) ($validated['risk_level'] ?? '0') === '1') {
                $locked->update(['status' => 'risk_hold']);

                return;
            }

            $order = SalesOrder::query()->lockForUpdate()->findOrFail($locked->sales_order_id);
            $due = $this->postedDueAmount($order);
            if ((float) $locked->amount > $due + 0.00001) {
                $locked->update(['status' => 'failed']);

                return;
            }

            $payment = CustomerPayment::query()->create([
                'payment_no' => 'TMP-'.Str::random(20),
                'sales_order_id' => $order->id,
                'amount' => $locked->amount,
                'payment_date' => now()->toDateString(),
                'method' => 'online',
                'reference_no' => $locked->bank_tran_id ?: $locked->val_id,
                'status' => 'posted',
                'created_by' => $locked->created_by,
                'remarks' => 'SSLCommerz payment '.$locked->tran_id,
            ]);
            $payment->update([
                'payment_no' => 'CPAY-'.str_pad((string) $payment->id, 6, '0', STR_PAD_LEFT),
            ]);

            $locked->update([
                'status' => 'success',
                'customer_payment_id' => $payment->id,
            ]);

            $this->recalculateSalesOrder($order);
        }, 3);
    }

    private function markTransaction(PaymentTransaction $transaction, string $status, array $response): void
    {
        DB::transaction(function () use ($transaction, $status, $response): void {
            $locked = PaymentTransaction::query()->lockForUpdate()->findOrFail($transaction->id);
            if (! in_array($locked->status, ['success', 'risk_hold'], true)) {
                $locked->update([
                    'status' => $status,
                    'gateway_response' => $response,
                ]);
            }
        }, 3);
    }

    private function findTransactionFromCallback(Request $request): ?PaymentTransaction
    {
        $tranId = (string) $request->input('tran_id', '');
        if ($tranId === '') {
            return null;
        }

        return PaymentTransaction::query()->where('tran_id', $tranId)->first();
    }

    private function callbackResponse(PaymentTransaction $transaction, string $status): array
    {
        return array_merge((array) $transaction->gateway_response, [
            'callback_status' => $status,
        ]);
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

    private function redirectResult(string $status, ?string $token): RedirectResponse
    {
        $path = match ($status) {
            'success' => '/payment/success',
            'cancelled' => '/payment/cancelled',
            'risk_hold' => '/payment/risk',
            default => '/payment/failed',
        };

        $frontUrl = rtrim((string) env('FRONTEND_URL', env('VUE_FRONTEND_URL', 'http://localhost:8081')), '/');
        $query = $token ? '?token='.rawurlencode($token) : '';

        return redirect()->away($frontUrl.$path.$query);
    }

    private function randomHex(int $bytes): string
    {
        return bin2hex(random_bytes($bytes));
    }
}
