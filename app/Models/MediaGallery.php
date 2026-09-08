<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class MediaGallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'module',
        'title',
        'image_path',
        'caption',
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

    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                $fallback = 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=80';
                return \App\Services\ImageService::url($this->image_path, $fallback);
            }
        );
    }


    public function scopeModule($query, string $module)
    {
        return $query->where('module', $module)->where('is_active', true)->orderBy('order');
    }
}
