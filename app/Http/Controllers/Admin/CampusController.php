<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Campus;
use App\Models\CampusImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CampusController extends Controller
{
    public function index()
    {
        $campuses = Campus::withCount('images')->get();

        return view('admin.campuses.index', compact('campuses'));
    }

    public function create()
    {
        return view('admin.campuses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string', 'max:250'],
            'phone' => ['nullable', 'string', 'max:50'],
            'schedule' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'gallery_images.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'google_maps_url' => ['nullable', 'url', 'max:500'],
            'is_active' => ['boolean'],
        ]);

        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $count = 1;
        while (Campus::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$count}";
            $count++;
        }

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('campuses', 'public');
        }

        $campus = Campus::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'address' => $validated['address'],
            'phone' => $validated['phone'] ?? null,
            'schedule' => $validated['schedule'] ?? null,
            'description' => $validated['description'] ?? null,
            'cover_image' => $coverPath,
            'google_maps_url' => $validated['google_maps_url'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $idx => $file) {
                $imgPath = $file->store('campuses/gallery', 'public');
                CampusImage::create([
                    'campus_id' => $campus->id,
                    'image_path' => $imgPath,
                    'caption' => "{$campus->name} - Fotografía " . ($idx + 1),
                    'order' => $idx + 1,
                ]);
            }
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'module' => 'campuses',
            'description' => "Sede {$campus->name} creada.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.campuses.index')
            ->with('success', 'Sede registrada exitosamente.');
    }

    public function edit(Campus $campus)
    {
        $campus->load('images');
        return view('admin.campuses.edit', compact('campus'));
    }

    public function update(Request $request, Campus $campus)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string', 'max:250'],
            'phone' => ['nullable', 'string', 'max:50'],
            'schedule' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'gallery_images.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'google_maps_url' => ['nullable', 'url', 'max:500'],
            'is_active' => ['boolean'],
        ]);

        $coverPath = $campus->cover_image;
        if ($request->hasFile('cover_image')) {
            if ($campus->cover_image && !str_starts_with($campus->cover_image, 'http')) {
                Storage::disk('public')->delete($campus->cover_image);
            }
            $coverPath = $request->file('cover_image')->store('campuses', 'public');
        }

        $campus->update([
            'name' => $validated['name'],
            'address' => $validated['address'],
            'phone' => $validated['phone'] ?? null,
            'schedule' => $validated['schedule'] ?? null,
            'description' => $validated['description'] ?? null,
            'cover_image' => $coverPath,
            'google_maps_url' => $validated['google_maps_url'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        if ($request->hasFile('gallery_images')) {
            $currentMaxOrder = $campus->images()->max('order') ?? 0;
            foreach ($request->file('gallery_images') as $idx => $file) {
                $imgPath = $file->store('campuses/gallery', 'public');
                CampusImage::create([
                    'campus_id' => $campus->id,
                    'image_path' => $imgPath,
                    'caption' => "{$campus->name} - Fotografía " . ($currentMaxOrder + $idx + 1),
                    'order' => $currentMaxOrder + $idx + 1,
                ]);
            }
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'module' => 'campuses',
            'description' => "Sede {$campus->name} actualizada.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.campuses.index')
            ->with('success', 'Información de la sede actualizada.');
    }

    public function destroyImage(CampusImage $campusImage)
    {
        if ($campusImage->image_path && !str_starts_with($campusImage->image_path, 'http')) {
            Storage::disk('public')->delete($campusImage->image_path);
        }

        $campusImage->delete();

        return back()->with('success', 'Fotografía de galería eliminada.');
    }

    public function destroy(Request $request, Campus $campus)
    {
        if ($campus->cover_image && !str_starts_with($campus->cover_image, 'http')) {
            Storage::disk('public')->delete($campus->cover_image);
        }

        foreach ($campus->images as $img) {
            if ($img->image_path && !str_starts_with($img->image_path, 'http')) {
                Storage::disk('public')->delete($img->image_path);
            }
        }

        $name = $campus->name;
        $campus->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'module' => 'campuses',
            'description' => "Sede {$name} eliminada.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.campuses.index')
            ->with('success', 'Sede eliminada correctamente.');
    }
}