<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    public const STATUSES = [
        'draft',
        'dispatched',
        'in_transit',
        'delivered',
        'cancelled',
    ];

    protected $fillable = [
        'shipment_no',
        'sales_order_id',
        'carrier_name',
        'tracking_no',
        'shipment_date',
        'expected_delivery_date',
        'delivered_date',
        'status',
        'created_by',
        'remarks',
    ];

    protected $casts = [
        'shipment_date' => 'date',
        'expected_delivery_date' => 'date',
        'delivered_date' => 'date',
    ];

    public function salesOrder(): BelongsTo
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShipmentItem::class);
    }
}
