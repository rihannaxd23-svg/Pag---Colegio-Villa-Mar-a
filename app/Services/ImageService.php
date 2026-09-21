<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageService
{
    /**
     * Disco por defecto para archivos públicos administrables.
     */
    public const DISK = 'public';

    /**
     * Subir y almacenar una imagen nueva en el almacenamiento público.
     *
     * @param UploadedFile $file
     * @param string $directory Subdirectorio dentro de storage/app/public (ej: 'teachers', 'news', 'settings/hero')
     * @return string Ruta relativa guardada en disco
     * @throws \RuntimeException Si el archivo no se pudo guardar o no existe en disco
     */
    public static function store(UploadedFile $file, string $directory): string
    {
        $path = $file->store($directory, self::DISK);

        if (!$path || !Storage::disk(self::DISK)->exists($path)) {
            throw new \RuntimeException("No se pudo almacenar la imagen en el directorio: {$directory}");
        }

        return $path;
    }

    /**
     * Reemplazar una imagen existente de forma segura:
     * 1. Sube la nueva imagen.
     * 2. Confirma que el archivo nuevo existe en disco.
     * 3. Si se guardó exitosamente, elimina de forma segura la imagen anterior (si es local y existe).
     * 4. Retorna la nueva ruta.
     * Si la subida falla, la imagen anterior se conserva intacta.
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param string|null $oldPath
     * @return string Nueva ruta relativa
     */
    public static function replace(UploadedFile $file, string $directory, ?string $oldPath = null): string
    {
        $newPath = self::store($file, $directory);

        // Si la nueva imagen se guardó correctamente, eliminamos la anterior
        if ($oldPath) {
            self::delete($oldPath);
        }

        return $newPath;
    }

    /**
     * Eliminar una imagen de forma segura del almacenamiento público.
     * NUNCA elimina:
     * - URLs externas (http:// o https://)
     * - Archivos estáticos del proyecto en public/ (/images/... o images/...)
     *
     * @param string|null $path
     * @return bool True si se eliminó, false si no correspondía o no existía
     */
    public static function delete(?string $path): bool
    {
        if (empty($path)) {
            return false;
        }

        // Proteger URLs externas
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return false;
        }

        // Proteger archivos estáticos de la carpeta public
        if (str_starts_with($path, '/') || str_starts_with($path, 'images/')) {
            return false;
        }

        // Eliminar solo si existe en el disco público
        if (Storage::disk(self::DISK)->exists($path)) {
            return Storage::disk(self::DISK)->delete($path);
        }

        return false;
    }

    /**
     * Generar la URL accesible para el frontend o admin con soporte para:
     * 1. URLs externas (Unsplash, etc.)
     * 2. Archivos estáticos en public/ (/images/...)
     * 3. Archivos locales en storage/app/public con cache-busting (?v=timestamp)
     * 4. Fallback automático si el archivo no existe en disco.
     *
     * @param string|null $path
     * @param string|null $fallback URL o path de respaldo si no existe imagen
     * @param bool $cacheBust Agregar parámetro ?v=mtime para evitar caché persistente del navegador
     * @return string|null
     */
    public static function url(?string $path, ?string $fallback = null, bool $cacheBust = true): ?string
    {
        if (empty($path)) {
            return $fallback;
        }

        // 1. URL externa directa
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        // 2. Ruta estática del proyecto (carpeta public/)
        if (str_starts_with($path, '/') || str_starts_with($path, 'images/')) {
            $cleanPath = ltrim($path, '/');
            if (file_exists(public_path($cleanPath))) {
                $v = $cacheBust ? '?v=' . filemtime(public_path($cleanPath)) : '';
                return asset($cleanPath) . $v;
            }
            return $fallback ?? asset($cleanPath);
        }

        // 3. Archivo en storage/app/public
        if (Storage::disk(self::DISK)->exists($path)) {
            $url = Storage::disk(self::DISK)->url($path);
            // La URL del disco es relativa para no depender de APP_URL; convertirla
            // al origen de la petición antes de entregarla a vistas y controladores.
            if (str_starts_with($url, '/')) {
                $url = asset(ltrim($url, '/'));
            }
            if ($cacheBust) {
                $mtime = Storage::disk(self::DISK)->lastModified($path);
                $url .= (str_contains($url, '?') ? '&' : '?') . 'v=' . $mtime;
            }
            return $url;
        }

        // 4. Si el archivo local no existe físicamente, devolver fallback para no mostrar imagen rota
        return $fallback;
    }
}
