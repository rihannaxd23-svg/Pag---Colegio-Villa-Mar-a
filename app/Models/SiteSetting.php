<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
        'label',
    ];

    /**
     * Obtener valor de configuración por clave con fallback.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::rememberForever("site_setting_{$key}", function () use ($key, $default) {
            $setting = static::where('key', $key)->first();

            if (!$setting) {
                return $default;
            }

            return static::castValue($setting, $default);
        });
    }

    /**
     * Guardar o actualizar valor de configuración y refrescar caché.
     */
    public static function set(string $key, mixed $value, string $group = 'general', string $type = 'text', ?string $label = null): self
    {
        $stringValue = is_array($value) ? json_encode($value) : (string) $value;

        $setting = static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $stringValue,
                'group' => $group,
                'type'  => $type,
                'label' => $label ?? ucwords(str_replace('_', ' ', $key)),
            ]
        );

        Cache::forget("site_setting_{$key}");
        Cache::forget('site_settings_all');

        return $setting;
    }

    /**
     * Obtener todas las configuraciones mapeadas en caché.
     */
    public static function getAllCached(): array
    {
        return Cache::remember('site_settings_all', 3600, function () {
            return static::all()->mapWithKeys(function ($setting) {
                return [$setting->key => static::castValue($setting)];
            })->toArray();
        });
    }

    /**
     * Convertir el valor crudo del setting según su tipo.
     */
    private static function castValue(self $setting, mixed $default = null): mixed
    {
        if ($setting->type === 'json') {
            return json_decode($setting->value, true) ?? $default;
        }

        if ($setting->type === 'boolean') {
            return filter_var($setting->value, FILTER_VALIDATE_BOOLEAN);
        }

        if ($setting->type === 'image' && $setting->value) {
            if (str_starts_with($setting->value, 'http')) {
                return $setting->value;
            }

            if (str_starts_with($setting->value, '/') || str_starts_with($setting->value, 'images/')) {
                return asset(ltrim($setting->value, '/'));
            }

            return Storage::disk('public')->url($setting->value);
        }

        return $setting->value ?? $default;
    }
}