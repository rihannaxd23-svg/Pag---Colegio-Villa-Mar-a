<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\MediaGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MediaGalleryController extends Controller
{
    /**
     * Módulos sugeridos / estándar para categorizar la galería multimedia
     */
        public static function getAvailableModules(): array
    {
        return [
            'hero'            => 'Inicio — Portada / Hero Principal',
            'conocenos'       => 'Conócenos — Banner de Cabecera',
            'docentes'        => 'Docentes — Banner de Cabecera',
            'niveles'         => 'Niveles Educativos — Banner General',
            'estimulacion'    => 'Estimulación Temprana — Banner de Cabecera',
            'inicial'         => 'Nivel Inicial — Banner de Cabecera',
            'primaria'        => 'Nivel Primaria — Banner de Cabecera',
            'secundaria'      => 'Nivel Secundaria — Banner de Cabecera',
            'talleres'        => 'Talleres & Deportes — Banner de Cabecera',
            'infraestructura' => 'Infraestructura — Banner de Cabecera',
            'eventos'         => 'Eventos & Calendario — Banner de Cabecera',
            'noticias'        => 'Noticias & Blog — Banner de Cabecera',
            'sedes'           => 'Sedes & Campus — Banner de Cabecera',
            'galeria'         => 'Galería Institucional — Banner de Cabecera',
            'academia'        => 'Academia Villa María — Banner de Cabecera',
            'admision'        => 'Admisión 2026 — Banner de Cabecera',
            'contacto'        => 'Contacto & Visitas — Banner de Cabecera',
            'pedagogia'       => 'Modelo Pedagógico (Aulas & STEAM)',
            'vida-villamaria' => 'Vida en Villa María (Slider de Inicio)',
            'comunidad'       => 'Nuestra Comunidad (Fotos Conócenos)',
            'general'         => 'General / Institucional',
        ];
    }

    public function index(Request $request)
    {
        $module = $request->get('module', 'all');
        $search = $request->get('search');

        $query = MediaGallery::query();

        if ($module !== 'all' && !empty($module)) {
            $query->where('module', $module);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('caption', 'like', "%{$search}%")
                  ->orWhere('module', 'like', "%{$search}%");
            });
        }

        $galleries = $query->orderBy('module')->orderBy('order')->paginate(15)->withQueryString();

        $modulesList = MediaGallery::select('module')
            ->distinct()
            ->pluck('module')
            ->toArray();

        $availableModules = self::getAvailableModules();

        return view('admin.media-galleries.index', compact('galleries', 'modulesList', 'availableModules', 'module', 'search'));
    }

    public function create()
    {
        $availableModules = self::getAvailableModules();
        $nextOrder = (MediaGallery::max('order') ?? 0) + 1;

        return view('admin.media-galleries.create', compact('availableModules', 'nextOrder'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'module'    => ['required', 'string', 'max:100'],
            'title'     => ['required', 'string', 'max:200'],
            'caption'   => ['nullable', 'string', 'max:500'],
            'image'     => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'order'     => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'module.required' => 'El módulo o categoría es obligatorio.',
            'title.required'  => 'El título de la imagen es obligatorio.',
            'image.required'  => 'Debe subir un archivo de imagen.',
            'image.image'     => 'El archivo debe ser una imagen válida.',
            'image.max'       => 'La imagen no debe superar los 5MB.',
        ]);

        $imagePath = \App\Services\ImageService::store($request->file('image'), 'galleries');

        $gallery = MediaGallery::create([
            'module'     => strtolower(trim($validated['module'])),
            'title'      => $validated['title'],
            'caption'    => $validated['caption'] ?? null,
            'image_path' => $imagePath,
            'order'      => $validated['order'] ?? ((MediaGallery::where('module', $validated['module'])->max('order') ?? 0) + 1),
            'is_active'  => $request->boolean('is_active', true),
        ]);

        ActivityLog::record('created', 'media-galleries', "Imagen '{$gallery->title}' agregada a la galería ({$gallery->module}).");

        return redirect()->route('admin.media-galleries.index')
            ->with('success', 'Imagen agregada a la galería exitosamente.');
    }

    public function edit(MediaGallery $mediaGallery)
    {
        $availableModules = self::getAvailableModules();

        return view('admin.media-galleries.edit', compact('mediaGallery', 'availableModules'));
    }

    public function update(Request $request, MediaGallery $mediaGallery)
    {
        $validated = $request->validate([
            'module'    => ['required', 'string', 'max:100'],
            'title'     => ['required', 'string', 'max:200'],
            'caption'   => ['nullable', 'string', 'max:500'],
            'image'     => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'order'     => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'module.required' => 'El módulo o categoría es obligatorio.',
            'title.required'  => 'El título de la imagen es obligatorio.',
            'image.image'     => 'El archivo debe ser una imagen válida.',
            'image.max'       => 'La imagen no debe superar los 5MB.',
        ]);

        $imagePath = $mediaGallery->image_path;
        if ($request->hasFile('image')) {
            $imagePath = \App\Services\ImageService::replace($request->file('image'), 'galleries', $mediaGallery->image_path);
        }

        $mediaGallery->update([
            'module'     => strtolower(trim($validated['module'])),
            'title'      => $validated['title'],
            'caption'    => $validated['caption'] ?? null,
            'image_path' => $imagePath,
            'order'      => $validated['order'] ?? $mediaGallery->order,
            'is_active'  => $request->boolean('is_active'),
        ]);

        ActivityLog::record('updated', 'media-galleries', "Imagen '{$mediaGallery->title}' de la galería actualizada.");

        return redirect()->route('admin.media-galleries.index')
            ->with('success', 'Imagen de la galería actualizada con éxito.');
    }

    public function destroy(Request $request, MediaGallery $mediaGallery)
    {
        \App\Services\ImageService::delete($mediaGallery->image_path);

        $title = $mediaGallery->title;
        $mediaGallery->delete();

        ActivityLog::record('deleted', 'media-galleries', "Imagen '{$title}' eliminada de la galería.");

        return redirect()->route('admin.media-galleries.index')
            ->with('success', 'Imagen eliminada de la galería.');
    }
}
