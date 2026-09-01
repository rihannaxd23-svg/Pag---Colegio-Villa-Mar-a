<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\HistoryTimeline;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class HistoryTimelineController extends Controller
{
    public function index()
    {
        $timelines = HistoryTimeline::orderBy('order')->get();

        return view('admin.history.index', compact('timelines'));
    }

    public function create()
    {
        return view('admin.history.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'year_label' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'order' => ['nullable', 'integer'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('history', 'public');
        }

        $timeline = HistoryTimeline::create([
            'year_label' => $validated['year_label'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'image' => $imagePath,
            'order' => $validated['order'] ?? (HistoryTimeline::max('order') + 1),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'module' => 'history',
            'description' => "Hito histórico {$timeline->year_label} creado.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.history.index')
            ->with('success', 'Hito histórico registrado correctamente.');
    }

    public function edit(HistoryTimeline $history)
    {
        return view('admin.history.edit', compact('history'));
    }

    public function update(Request $request, HistoryTimeline $history)
    {
        $validated = $request->validate([
            'year_label' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'order' => ['nullable', 'integer'],
        ]);

        $imagePath = $history->image;
        if ($request->hasFile('image')) {
            if ($history->image && !str_starts_with($history->image, 'http')) {
                Storage::disk('public')->delete($history->image);
            }
            $imagePath = $request->file('image')->store('history', 'public');
        }

        $history->update([
            'year_label' => $validated['year_label'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'image' => $imagePath,
            'order' => $validated['order'] ?? $history->order,
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'module' => 'history',
            'description' => "Hito histórico {$history->year_label} actualizado.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.history.index')
            ->with('success', 'Hito histórico actualizado con éxito.');
    }

    public function destroy(Request $request, HistoryTimeline $history)
    {
        if ($history->image && !str_starts_with($history->image, 'http')) {
            Storage::disk('public')->delete($history->image);
        }

        $label = $history->year_label;
        $history->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'module' => 'history',
            'description' => "Hito histórico {$label} eliminado.",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.history.index')
            ->with('success', 'Hito histórico eliminado.');
    }
}