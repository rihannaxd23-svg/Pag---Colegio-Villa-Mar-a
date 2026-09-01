<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademyCourse;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AcademyCourseController extends Controller
{
    public function index()
    {
        $courses = AcademyCourse::orderBy('order')->paginate(10);

        return view('admin.academy.index', compact('courses'));
    }

    public function create()
    {
        return view('admin.academy.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'schedule' => ['nullable', 'string', 'max:150'],
            'modality' => ['required', 'string', 'max:50'],
            'duration' => ['nullable', 'string', 'max:100'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'description' => ['nullable', 'string'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['boolean'],
        ]);

        $slug = Str::slug($validated['title']);
        $originalSlug = $slug;
        $counter = 1;
        while (AcademyCourse::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('academy', 'public');
        }

        $course = AcademyCourse::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'schedule' => $validated['schedule'] ?? null,
            'modality' => $validated['modality'],
            'duration' => $validated['duration'] ?? null,
            'price' => $validated['price'] ?? null,
            'image' => $imagePath,
            'description' => $validated['description'] ?? null,
            'order' => $validated['order'] ?? (AcademyCourse::max('order') + 1),
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'module' => 'academy',
            'description' => "Curso {$course->title} registrado.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.academy.index')
            ->with('success', 'Curso de academia creado exitosamente.');
    }

    public function edit(AcademyCourse $academy)
    {
        return view('admin.academy.edit', ['course' => $academy]);
    }

    public function update(Request $request, AcademyCourse $academy)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'schedule' => ['nullable', 'string', 'max:150'],
            'modality' => ['required', 'string', 'max:50'],
            'duration' => ['nullable', 'string', 'max:100'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'description' => ['nullable', 'string'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['boolean'],
        ]);

        $imagePath = $academy->image;
        if ($request->hasFile('image')) {
            if ($academy->image && !str_starts_with($academy->image, 'http')) {
                Storage::disk('public')->delete($academy->image);
            }
            $imagePath = $request->file('image')->store('academy', 'public');
        }

        $academy->update([
            'title' => $validated['title'],
            'schedule' => $validated['schedule'] ?? null,
            'modality' => $validated['modality'],
            'duration' => $validated['duration'] ?? null,
            'price' => $validated['price'] ?? null,
            'image' => $imagePath,
            'description' => $validated['description'] ?? null,
            'order' => $validated['order'] ?? $academy->order,
            'is_active' => $request->boolean('is_active'),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'module' => 'academy',
            'description' => "Curso {$academy->title} actualizado.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.academy.index')
            ->with('success', 'Curso de academia actualizado.');
    }

    public function destroy(Request $request, AcademyCourse $academy)
    {
        if ($academy->image && !str_starts_with($academy->image, 'http')) {
            Storage::disk('public')->delete($academy->image);
        }

        $title = $academy->title;
        $academy->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'module' => 'academy',
            'description' => "Curso {$title} eliminado.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.academy.index')
            ->with('success', 'Curso de academia eliminado.');
    }
}