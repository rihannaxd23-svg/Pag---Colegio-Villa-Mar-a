<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\EducationLevel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EducationLevelController extends Controller
{
    public function index()
    {
        $levels = EducationLevel::orderBy('order')->get();

        return view('admin.education-levels.index', compact('levels'));
    }

    public function create()
    {
        return view('admin.education-levels.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'subtitle' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'features' => ['nullable', 'string'], // Entrado como líneas de texto
            'order' => ['nullable', 'integer'],
            'is_active' => ['boolean'],
        ]);

        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $counter = 1;
        while (EducationLevel::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }

        $featuresArray = [];
        if (!empty($request->input('features'))) {
            $featuresArray = array_filter(array_map('trim', explode("\n", $request->input('features'))));
        }

        $imagePath = null;
        if ($request->hasFile('cover_image')) {
            $imagePath = $request->file('cover_image')->store('education_levels', 'public');
        }

        $level = EducationLevel::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'cover_image' => $imagePath,
            'features' => array_values($featuresArray),
            'order' => $validated['order'] ?? (EducationLevel::max('order') + 1),
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'module' => 'education_levels',
            'description' => "Nivel educativo {$level->name} creado.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.education-levels.index')
            ->with('success', 'Nivel educativo creado con éxito.');
    }

    public function edit(EducationLevel $educationLevel)
    {
        return view('admin.education-levels.edit', compact('educationLevel'));
    }

    public function update(Request $request, EducationLevel $educationLevel)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'subtitle' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'features' => ['nullable', 'string'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['boolean'],
        ]);

        $featuresArray = [];
        if ($request->filled('features')) {
            $featuresArray = array_filter(array_map('trim', explode("\n", $request->input('features'))));
        }

        $imagePath = $educationLevel->cover_image;
        if ($request->hasFile('cover_image')) {
            if ($educationLevel->cover_image && !str_starts_with($educationLevel->cover_image, 'http')) {
                Storage::disk('public')->delete($educationLevel->cover_image);
            }
            $imagePath = $request->file('cover_image')->store('education_levels', 'public');
        }

        $educationLevel->update([
            'name' => $validated['name'],
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'cover_image' => $imagePath,
            'features' => array_values($featuresArray),
            'order' => $validated['order'] ?? $educationLevel->order,
            'is_active' => $request->boolean('is_active'),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'module' => 'education_levels',
            'description' => "Nivel educativo {$educationLevel->name} actualizado.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.education-levels.index')
            ->with('success', 'Nivel educativo actualizado con éxito.');
    }

    public function destroy(Request $request, EducationLevel $educationLevel)
    {
        if ($educationLevel->cover_image && !str_starts_with($educationLevel->cover_image, 'http')) {
            Storage::disk('public')->delete($educationLevel->cover_image);
        }

        $name = $educationLevel->name;
        $educationLevel->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'module' => 'education_levels',
            'description' => "Nivel educativo {$name} eliminado.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.education-levels.index')
            ->with('success', 'Nivel educativo eliminado con éxito.');
    }
}