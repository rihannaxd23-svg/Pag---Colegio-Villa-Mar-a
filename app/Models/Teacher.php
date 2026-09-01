<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'position',
        'type',
        'photo',
        'bio',
        'email',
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

    protected function photoUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->photo) {
                    return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=002F6C&color=ffffff';
                }
                return str_starts_with($this->photo, 'http')
                    ? $this->photo
                    : Storage::disk('public')->url($this->photo);
            }
        );
    }
    public function scopeActive($query)
{
    return $query->where('is_active', true)->orderBy('order');
}
}
