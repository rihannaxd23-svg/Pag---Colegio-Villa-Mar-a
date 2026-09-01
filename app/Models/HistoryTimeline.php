<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HistoryTimeline extends Model
{
    use HasFactory;

    protected $fillable = [
        'year_label',
        'title',
        'description',
        'image',
        'order',
    ];

    protected function casts(): array
    {
        return [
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

