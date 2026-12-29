<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerPayment extends Model
{
    public const METHODS = ['cash', 'bank', 'cheque', 'mobile', 'online'];

    public const STATUSES = ['posted', 'cancelled'];

    protected $fillable = [
        'payment_no',
        'sales_order_id',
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

    public function salesOrder(): BelongsTo
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function payments()
    {
        return $this->hasMany(CustomerPayment::class);
    }
}
