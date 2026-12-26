<?php

namespace App\Models;

use Database\Factories\InquiryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inquiry extends Model
{
    /** @use HasFactory<InquiryFactory> */
    use HasFactory;

    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'qualified' => 'Qualified',
        'closed' => 'Closed',
    ];

    protected $fillable = [
        'inquiry_number',
        'type',
        'name',
        'company_name',
        'email',
        'phone',
        'country',
        'message',
        'attachment_path',
        'status',
        'handled_by',
    ];

    protected function casts(): array
    {
        return [
            'handled_by' => 'integer',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(InquiryItem::class);
    }

    public function handledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
