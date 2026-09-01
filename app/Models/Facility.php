<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Facility extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'description',
        'cover_image',
        'order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'order' => 'integer',
        ];
    }

    public function images(): HasMany
    {
        return $this->hasMany(FacilityImage::class)->orderBy('order');
    }

    protected function coverImageUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->cover_image) {
                    return null;
                }
                if (str_starts_with($this->cover_image, 'http')) {
                    return $this->cover_image;
                }
                return Storage::disk('public')->exists($this->cover_image)
                    ? Storage::disk('public')->url($this->cover_image)
                    : null;
            }
        );
    }
}

