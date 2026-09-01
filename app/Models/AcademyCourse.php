<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class AcademyCourse extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'schedule',
        'modality',
        'duration',
        'image',
        'description',
        'price',
        'order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
            'order' => 'integer',
        ];
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->image) {
                    return null;
                }
                if (str_starts_with($this->image, 'http')) {
                    return $this->image;
                }
                return Storage::disk('public')->exists($this->image)
                    ? Storage::disk('public')->url($this->image)
                    : null;
            }
        );
    }
}

