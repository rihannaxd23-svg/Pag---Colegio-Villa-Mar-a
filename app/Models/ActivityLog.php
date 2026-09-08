<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'module',
        'description',
        'ip_address',
        'properties',
    ];

    protected function casts(): array
    {
        return [
            'properties' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted(): void
    {
        static::creating(function ($log) {
            if (empty($log->properties)) {
                $log->properties = array_filter([
                    'ip' => request()?->ip(),
                    'user_agent' => request()?->userAgent(),
                ]);
            }
        });
    }

    /**
     * Registrar un log de actividad con propiedades y metadata contextual.
     */
    public static function record(string $action, string $module, string $description, ?array $properties = null, ?int $userId = null): self
    {
        $meta = [
            'ip' => request()?->ip(),
            'user_agent' => request()?->userAgent(),
            'url' => request()?->fullUrl(),
        ];

        if ($properties) {
            $meta = array_merge($meta, $properties);
        }

        return static::create([
            'user_id'     => $userId ?? \Illuminate\Support\Facades\Auth::id(),
            'action'      => $action,
            'module'      => $module,
            'description' => $description,
            'ip_address'  => request()?->ip(),
            'properties'  => $meta,
        ]);
    }
}
