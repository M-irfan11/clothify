<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackingCartonItem extends Model
{
    protected $fillable = [
        'packing_carton_id',
        'sales_order_item_id',
        'quantity',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];

    public function packingCarton(): BelongsTo
    {
        return $this->belongsTo(PackingCarton::class);
    }

    public function salesOrderItem(): BelongsTo
    {
        return $this->belongsTo(SaleOrderItem::class);
    }
}
