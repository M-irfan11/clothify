<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupplierPayment extends Model
{
    public const METHODS = ['cash', 'bank', 'cheque', 'mobile'];

    public const STATUSES = ['posted', 'cancelled'];

    protected $fillable = [
        'payment_no',
        'purchase_order_id',
        'amount',
        'payment_date',
        'method',
        'reference_no',
        'status',
        'created_by',
        'remarks',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
    ];

    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // শুধু posted payment
    public function scopePosted(Builder $query): Builder
    {
        return $query->where('status', 'posted');
    }
}
