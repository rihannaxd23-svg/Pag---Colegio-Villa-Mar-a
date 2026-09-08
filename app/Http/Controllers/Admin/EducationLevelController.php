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
            'dark_card_badge' => ['nullable', 'string', 'max:150'],
            'dark_card_title' => ['nullable', 'string', 'max:250'],
            'dark_card_desc' => ['nullable', 'string'],
            'cycles' => ['nullable', 'array'],
            'stats' => ['nullable', 'array'],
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

        $cyclesArray = [];
        if ($request->has('cycles') && is_array($request->input('cycles'))) {
            foreach ($request->input('cycles') as $c) {
                if (!empty($c['title']) || !empty($c['badge'])) {
                    $cyclesArray[] = [
                        'badge' => trim($c['badge'] ?? ''),
                        'title' => trim($c['title'] ?? ''),
                        'description' => trim($c['description'] ?? ''),
                        'icon' => trim($c['icon'] ?? ''),
                    ];
                }
            }
        }

        $statsArray = [];
        if ($request->has('stats') && is_array($request->input('stats'))) {
            foreach ($request->input('stats') as $s) {
                if (!empty($s['value']) || !empty($s['label'])) {
                    $statsArray[] = [
                        'value' => trim($s['value'] ?? ''),
                        'label' => trim($s['label'] ?? ''),
                    ];
                }
            }
        }

        $imagePath = null;
        if ($request->hasFile('cover_image')) {
            $imagePath = \App\Services\ImageService::store($request->file('cover_image'), 'education_levels');
        }

        $level = EducationLevel::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'cover_image' => $imagePath,
            'features' => array_values($featuresArray),
            'cycles' => !empty($cyclesArray) ? $cyclesArray : null,
            'dark_card_badge' => $validated['dark_card_badge'] ?? null,
            'dark_card_title' => $validated['dark_card_title'] ?? null,
            'dark_card_desc' => $validated['dark_card_desc'] ?? null,
            'stats' => !empty($statsArray) ? $statsArray : null,
            'order' => $validated['order'] ?? (EducationLevel::max('order') + 1),
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::record('created', 'education_levels', "Nivel educativo {$level->name} creado.");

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
            'dark_card_badge' => ['nullable', 'string', 'max:150'],
            'dark_card_title' => ['nullable', 'string', 'max:250'],
            'dark_card_desc' => ['nullable', 'string'],
            'cycles' => ['nullable', 'array'],
            'stats' => ['nullable', 'array'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['boolean'],
        ]);

        $featuresArray = [];
        if ($request->filled('features')) {
            $featuresArray = array_filter(array_map('trim', explode("\n", $request->input('features'))));
        }

        $cyclesArray = [];
        if ($request->has('cycles') && is_array($request->input('cycles'))) {
            foreach ($request->input('cycles') as $c) {
                if (!empty($c['title']) || !empty($c['badge'])) {
                    $cyclesArray[] = [
                        'badge' => trim($c['badge'] ?? ''),
                        'title' => trim($c['title'] ?? ''),
                        'description' => trim($c['description'] ?? ''),
                        'icon' => trim($c['icon'] ?? ''),
                    ];
                }
            }
        }

        $statsArray = [];
        if ($request->has('stats') && is_array($request->input('stats'))) {
            foreach ($request->input('stats') as $s) {
                if (!empty($s['value']) || !empty($s['label'])) {
                    $statsArray[] = [
                        'value' => trim($s['value'] ?? ''),
                        'label' => trim($s['label'] ?? ''),
                    ];
                }
            }
        }

        $imagePath = $educationLevel->cover_image;
        if ($request->hasFile('cover_image')) {
            $imagePath = \App\Services\ImageService::replace($request->file('cover_image'), 'education_levels', $educationLevel->cover_image);
        }

        $educationLevel->update([
            'name' => $validated['name'],
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'cover_image' => $imagePath,
            'features' => array_values($featuresArray),
            'cycles' => !empty($cyclesArray) ? $cyclesArray : null,
            'dark_card_badge' => $validated['dark_card_badge'] ?? null,
            'dark_card_title' => $validated['dark_card_title'] ?? null,
            'dark_card_desc' => $validated['dark_card_desc'] ?? null,
            'stats' => !empty($statsArray) ? $statsArray : null,
            'order' => $validated['order'] ?? $educationLevel->order,
            'is_active' => $request->boolean('is_active'),
        ]);

        ActivityLog::record('updated', 'education_levels', "Nivel educativo {$educationLevel->name} actualizado.");

        return redirect()->route('admin.education-levels.index')
            ->with('success', 'Nivel educativo actualizado con éxito.');
    }

    public function destroy(Request $request, EducationLevel $educationLevel)
    {
        \App\Services\ImageService::delete($educationLevel->cover_image);

        $name = $educationLevel->name;
        $educationLevel->delete();

        ActivityLog::record('deleted', 'education_levels', "Nivel educativo {$name} eliminado.");

        return redirect()->route('admin.education-levels.index')
            ->with('success', 'Nivel educativo eliminado con éxito.');
    }
}