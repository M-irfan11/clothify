<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentTransaction extends Model
{
    public const STATUSES = [
        'initiated',
        'success',
        'failed',
        'cancelled',
        'risk_hold',
    ];

    protected $fillable = [
        'sales_order_id',
        'tran_id',
        'link_token',
        'amount',
        'currency',
        'status',
        'val_id',
        'bank_tran_id',
        'card_type',
        'gateway_response',
        'customer_payment_id',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'gateway_response' => 'array',
    ];

    public function salesOrder(): BelongsTo
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function customerPayment(): BelongsTo
    {
        return $this->belongsTo(CustomerPayment::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
