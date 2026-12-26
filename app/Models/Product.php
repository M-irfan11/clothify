<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory;
    use SoftDeletes;

    public const CATEGORIES = [
        'tops' => 'Tops',
        'bottoms' => 'Bottoms',
        'dresses' => 'Dresses',
        'outerwear' => 'Outerwear',
        'accessories' => 'Accessories',
        'other' => 'Other',
    ];

    public const FEBRIC_TYPES = [
        'cotton' => 'Cotton',
        'polyester' => 'Polyester',
        'denim' => 'Denim',
        'linen' => 'Linen',
        'silk' => 'Silk',
        'wool' => 'Wool',
        'other' => 'Other',
    ];

    public const STATUSES = [
        'active' => 'Active',
        'inactive' => 'Inactive',
    ];

    protected $fillable = [
        'product_code',
        'product_name',
        'category',
        'febric_type',
        'description',
        'status',
        'slug',
        'is_published',
        'is_featured',
        'moq',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'moq' => 'integer',
        ];
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->active();
    }

    public function scopeAvailableForPublicCatalog(Builder $query): Builder
    {
        return $query->where('status', 'active')->where('is_published', true);
    }
}
