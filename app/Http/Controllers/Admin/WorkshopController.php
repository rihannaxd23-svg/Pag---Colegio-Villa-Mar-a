<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Workshop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WorkshopController extends Controller
{
    public function index(Request $request)
    {
        $query = Workshop::query();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $workshops = $query->orderBy('order')->paginate(12)->withQueryString();

        return view('admin.workshops.index', compact('workshops'));
    }

    public function create()
    {
        return view('admin.workshops.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:taller,deporte,arte,tecnologia'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'description' => ['nullable', 'string'],
            'schedule' => ['nullable', 'string', 'max:150'],
            'target_levels' => ['nullable', 'string', 'max:150'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['boolean'],
        ]);

        $slug = Str::slug($validated['title']);
        $originalSlug = $slug;
        $counter = 1;
        while (Workshop::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('workshops', 'public');
        }

        $workshop = Workshop::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'type' => $validated['type'],
            'image' => $imagePath,
            'description' => $validated['description'] ?? null,
            'schedule' => $validated['schedule'] ?? null,
            'target_levels' => $validated['target_levels'] ?? null,
            'order' => $validated['order'] ?? (Workshop::max('order') + 1),
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'module' => 'workshops',
            'description' => "Taller {$workshop->title} registrado.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.workshops.index')
            ->with('success', 'Taller registrado exitosamente.');
    }

    public function edit(Workshop $workshop)
    {
        return view('admin.workshops.edit', compact('workshop'));
    }

    public function update(Request $request, Workshop $workshop)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:taller,deporte,arte,tecnologia'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'description' => ['nullable', 'string'],
            'schedule' => ['nullable', 'string', 'max:150'],
            'target_levels' => ['nullable', 'string', 'max:150'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['boolean'],
        ]);

        $imagePath = $workshop->image;
        if ($request->hasFile('image')) {
            if ($workshop->image && !str_starts_with($workshop->image, 'http')) {
                Storage::disk('public')->delete($workshop->image);
            }
            $imagePath = $request->file('image')->store('workshops', 'public');
        }

        $workshop->update([
            'title' => $validated['title'],
            'type' => $validated['type'],
            'image' => $imagePath,
            'description' => $validated['description'] ?? null,
            'schedule' => $validated['schedule'] ?? null,
            'target_levels' => $validated['target_levels'] ?? null,
            'order' => $validated['order'] ?? $workshop->order,
            'is_active' => $request->boolean('is_active'),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'module' => 'workshops',
            'description' => "Taller {$workshop->title} actualizado.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.workshops.index')
            ->with('success', 'Taller actualizado correctamente.');
    }

    public function destroy(Request $request, Workshop $workshop)
    {
        if ($workshop->image && !str_starts_with($workshop->image, 'http')) {
            Storage::disk('public')->delete($workshop->image);
        }

        $title = $workshop->title;
        $workshop->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'module' => 'workshops',
            'description' => "Taller {$title} eliminado.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.workshops.index')
            ->with('success', 'Taller eliminado.');
    }
}