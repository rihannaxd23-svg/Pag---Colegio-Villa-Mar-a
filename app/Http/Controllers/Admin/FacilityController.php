<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Facility;
use App\Models\FacilityImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FacilityController extends Controller
{
    public function index()
    {
        $facilities = Facility::withCount('images')->orderBy('order')->get();

        return view('admin.facilities.index', compact('facilities'));
    }

    public function create()
    {
        return view('admin.facilities.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'gallery_images.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['boolean'],
        ]);

        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $count = 1;
        while (Facility::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$count}";
            $count++;
        }

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('facilities', 'public');
        }

        $facility = Facility::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'cover_image' => $coverPath,
            'order' => $validated['order'] ?? (Facility::max('order') + 1),
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $idx => $file) {
                $imgPath = $file->store('facilities/gallery', 'public');
                FacilityImage::create([
                    'facility_id' => $facility->id,
                    'image_path' => $imgPath,
                    'caption' => "{$facility->name} - Imagen " . ($idx + 1),
                    'order' => $idx + 1,
                ]);
            }
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'module' => 'facilities',
            'description' => "Espacio/Infraestructura {$facility->name} registrado.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Espacio de infraestructura creado exitosamente.');
    }

    public function edit(Facility $facility)
    {
        $facility->load('images');
        return view('admin.facilities.edit', compact('facility'));
    }

    public function update(Request $request, Facility $facility)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'gallery_images.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['boolean'],
        ]);

        $coverPath = $facility->cover_image;
        if ($request->hasFile('cover_image')) {
            if ($facility->cover_image && !str_starts_with($facility->cover_image, 'http')) {
                Storage::disk('public')->delete($facility->cover_image);
            }
            $coverPath = $request->file('cover_image')->store('facilities', 'public');
        }

        $facility->update([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'cover_image' => $coverPath,
            'order' => $validated['order'] ?? $facility->order,
            'is_active' => $request->boolean('is_active'),
        ]);

        if ($request->hasFile('gallery_images')) {
            $currentMaxOrder = $facility->images()->max('order') ?? 0;
            foreach ($request->file('gallery_images') as $idx => $file) {
                $imgPath = $file->store('facilities/gallery', 'public');
                FacilityImage::create([
                    'facility_id' => $facility->id,
                    'image_path' => $imgPath,
                    'caption' => "{$facility->name} - Foto " . ($currentMaxOrder + $idx + 1),
                    'order' => $currentMaxOrder + $idx + 1,
                ]);
            }
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'module' => 'facilities',
            'description' => "Espacio/Infraestructura {$facility->name} actualizado.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Espacio de infraestructura actualizado.');
    }

    public function destroyImage(FacilityImage $facilityImage)
    {
        if ($facilityImage->image_path && !str_starts_with($facilityImage->image_path, 'http')) {
            Storage::disk('public')->delete($facilityImage->image_path);
        }

        $facilityImage->delete();

        return back()->with('success', 'Fotografía de galería eliminada.');
    }

    public function destroy(Request $request, Facility $facility)
    {
        if ($facility->cover_image && !str_starts_with($facility->cover_image, 'http')) {
            Storage::disk('public')->delete($facility->cover_image);
        }

        foreach ($facility->images as $img) {
            if ($img->image_path && !str_starts_with($img->image_path, 'http')) {
                Storage::disk('public')->delete($img->image_path);
            }
        }

        $name = $facility->name;
        $facility->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'module' => 'facilities',
            'description' => "Espacio/Infraestructura {$name} eliminado.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Espacio de infraestructura eliminado.');
    }
}