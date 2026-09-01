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
                if (!$this->image_path) {
                    return null;
                }
                if (str_starts_with($this->image_path, 'http')) {
                    return $this->image_path;
                }
                return Storage::disk('public')->exists($this->image_path)
                    ? Storage::disk('public')->url($this->image_path)
                    : null;
            }
        );
    }


    public function scopeModule($query, string $module)
    {
        return $query->where('module', $module)->where('is_active', true)->orderBy('order');
    }
}
