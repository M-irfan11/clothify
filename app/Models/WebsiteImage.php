<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebsiteImage extends Model
{
    public const SLOTS = [
        'home-hero' => 'Home page - Hero image',
        'home-fabric' => 'Home page - Fabric image',
        'home-factory-main' => 'Home page - Factory gallery (main)',
        'home-factory-production' => 'Home page - Factory gallery (production)',
        'home-factory-apparel' => 'Home page - Factory gallery (apparel)',
        'home-buyer' => 'Home page - Buyer banner image',
        'about-company' => 'About page - Company image',
    ];

    protected $fillable = [
        'slot',
        'image_path',
        'alt_text',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'uploaded_by' => 'integer',
        ];
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
