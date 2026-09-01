<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::query();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $events = $query->orderBy('event_date', 'desc')->paginate(10)->withQueryString();

        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'event_date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'in:academico,deportivo,cultural,institucional'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'content' => ['required', 'string'],
            'is_featured' => ['boolean'],
            'is_active' => ['boolean'],
        ]);

        $slug = Str::slug($validated['title']);
        $originalSlug = $slug;
        $counter = 1;
        while (Event::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('events', 'public');
        }

        $event = Event::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'event_date' => $validated['event_date'],
            'location' => $validated['location'],
            'category' => $validated['category'],
            'image' => $imagePath,
            'content' => $validated['content'],
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'module' => 'events',
            'description' => "Evento {$event->title} programado.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.events.index')
            ->with('success', 'Evento creado exitosamente.');
    }

    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'event_date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'in:academico,deportivo,cultural,institucional'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'content' => ['required', 'string'],
            'is_featured' => ['boolean'],
            'is_active' => ['boolean'],
        ]);

        $imagePath = $event->image;
        if ($request->hasFile('image')) {
            if ($event->image && !str_starts_with($event->image, 'http')) {
                Storage::disk('public')->delete($event->image);
            }
            $imagePath = $request->file('image')->store('events', 'public');
        }

        $event->update([
            'title' => $validated['title'],
            'event_date' => $validated['event_date'],
            'location' => $validated['location'],
            'category' => $validated['category'],
            'image' => $imagePath,
            'content' => $validated['content'],
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'module' => 'events',
            'description' => "Evento {$event->title} actualizado.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.events.index')
            ->with('success', 'Evento actualizado exitosamente.');
    }

    public function destroy(Request $request, Event $event)
    {
        if ($event->image && !str_starts_with($event->image, 'http')) {
            Storage::disk('public')->delete($event->image);
        }

        $title = $event->title;
        $event->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'module' => 'events',
            'description' => "Evento {$title} eliminado.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.events.index')
            ->with('success', 'Evento eliminado.');
    }
}