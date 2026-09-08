<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class EducationLevel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'subtitle',
        'description',
        'cover_image',
        'features',
        'cycles',
        'dark_card_badge',
        'dark_card_title',
        'dark_card_desc',
        'stats',
        'order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'cycles' => 'array',
            'stats' => 'array',
            'is_active' => 'boolean',
            'order' => 'integer',
        ];
    }

    /**
     * Scope para obtener solo los niveles activos, ordenados.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }

    protected function coverImageUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                $fallback = 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1200&q=80';
                return \App\Services\ImageService::url($this->cover_image, $fallback);
            }
        );
    }
}