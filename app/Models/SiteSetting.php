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
     * Alias para get() con valor cacheado.
     */
    public static function getCached(string $key, mixed $default = null): mixed
    {
        return static::get($key, $default);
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
            $map = [];
            foreach (static::all() as $setting) {
                $cast = static::castValue($setting);
                $map[$setting->key] = new SiteSettingItem($cast, $setting->value, $setting->type);
            }
            return $map;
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

        if ($setting->type === 'image') {
            if (!$default && in_array($setting->key, ['logo_navbar', 'logo_footer', 'login_logo', 'favicon'])) {
                $default = asset('images/logo-villamaria.png');
            }
            return \App\Services\ImageService::url($setting->value, $default);
        }

        // Para text/textarea: si el valor es cadena vacía o solo espacios,
        // retornamos null/$default para que el operador ?? en Blade active el fallback.
        if (in_array($setting->type, ['text', 'textarea'], true)) {
            return (trim((string) ($setting->value ?? '')) !== '')
                ? $setting->value
                : $default;
        }

        return $setting->value ?? $default;
    }
}