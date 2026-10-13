<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $query = Teacher::query();

        if (in_array($request->type, ['directiva', 'estimulacion', 'inicial', 'primaria', 'secundaria'], true)) {
            $query->where('type', $request->type);
        }

        $teachers = $query->orderBy('order')->orderBy('name')->paginate(12)->withQueryString();

        return view('admin.teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('admin.teachers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'position' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:directiva,estimulacion,inicial,primaria,secundaria'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'bio' => ['nullable', 'string'],
            'email' => ['nullable', 'email', 'max:150'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['boolean'],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = \App\Services\ImageService::store($request->file('photo'), 'teachers');
        }

        $teacher = Teacher::create([
            'name' => $validated['name'],
            'position' => $validated['position'],
            'type' => $validated['type'],
            'photo' => $photoPath,
            'bio' => $validated['bio'] ?? null,
            'email' => $validated['email'] ?? null,
            'order' => $validated['order'] ?? (Teacher::max('order') + 1),
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::record('created', 'teachers', "Docente/Directivo {$teacher->name} registrado.");

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Docente registrado exitosamente.');
    }

    public function edit(Teacher $teacher)
    {
        return view('admin.teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'position' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:directiva,estimulacion,inicial,primaria,secundaria'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'bio' => ['nullable', 'string'],
            'email' => ['nullable', 'email', 'max:150'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['boolean'],
        ]);

        $photoPath = $teacher->photo;
        if ($request->hasFile('photo')) {
            $photoPath = \App\Services\ImageService::replace($request->file('photo'), 'teachers', $teacher->photo);
        }

        $teacher->update([
            'name' => $validated['name'],
            'position' => $validated['position'],
            'type' => $validated['type'],
            'photo' => $photoPath,
            'bio' => $validated['bio'] ?? null,
            'email' => $validated['email'] ?? null,
            'order' => $validated['order'] ?? $teacher->order,
            'is_active' => $request->boolean('is_active'),
        ]);

        ActivityLog::record('updated', 'teachers', "Docente/Directivo {$teacher->name} actualizado.");

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Información del docente actualizada correctamente.');
    }

    public function destroy(Request $request, Teacher $teacher)
    {
        \App\Services\ImageService::delete($teacher->photo);

        $name = $teacher->name;
        $teacher->delete();

        ActivityLog::record('deleted', 'teachers', "Docente/Directivo {$name} eliminado.");

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Docente eliminado correctamente.');
    }
}
