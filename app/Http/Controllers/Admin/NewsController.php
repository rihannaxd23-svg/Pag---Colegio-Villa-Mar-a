<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::query();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $news = $query->orderBy('published_at', 'desc')->paginate(10)->withQueryString();

        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:250'],
            'category' => ['required', 'string', 'in:institucional,academico,deportes,cultural,comunicado'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'is_featured' => ['boolean'],
            'published_at' => ['nullable', 'date'],
            'is_active' => ['boolean'],
        ]);

        $slug = Str::slug($validated['title']);
        $originalSlug = $slug;
        $counter = 1;
        while (News::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = \App\Services\ImageService::store($request->file('image'), 'news');
        }

        $news = News::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'image' => $imagePath,
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => $validated['content'],
            'is_featured' => $request->boolean('is_featured'),
            'published_at' => $validated['published_at'] ?? now(),
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::record('created', 'news', "Noticia '{$news->title}' publicada.", [
            'news_id'  => $news->id,
            'category' => $news->category,
        ]);

        return redirect()->route('admin.news.index')
            ->with('success', 'Noticia creada y publicada exitosamente.');
    }

    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, News $news)
    {
        $validated = $request->validate([
            'title'        => ['required', 'string', 'max:250'],
            'category'     => ['required', 'string', 'in:institucional,academico,deportes,cultural,comunicado'],
            'image'        => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'excerpt'      => ['nullable', 'string', 'max:500'],
            'content'      => ['required', 'string'],
            'is_featured'  => ['boolean'],
            'published_at' => ['nullable', 'date'],
            'is_active'    => ['boolean'],
        ]);

        $imagePath = $news->image;
        if ($request->hasFile('image')) {
            $imagePath = \App\Services\ImageService::replace($request->file('image'), 'news', $news->image);
        }

        $news->update([
            'title'        => $validated['title'],
            'category'     => $validated['category'],
            'image'        => $imagePath,
            'excerpt'      => $validated['excerpt'] ?? null,
            'content'      => $validated['content'],
            'is_featured'  => $request->boolean('is_featured'),
            'published_at' => $validated['published_at'] ?? $news->published_at,
            'is_active'    => $request->boolean('is_active'),
        ]);

        ActivityLog::record('updated', 'news', "Noticia '{$news->title}' actualizada.", [
            'news_id'  => $news->id,
            'category' => $news->category,
        ]);

        return redirect()->route('admin.news.index')
            ->with('success', 'Noticia actualizada exitosamente.');
    }

    public function destroy(Request $request, News $news)
    {
        \App\Services\ImageService::delete($news->image);

        $title = $news->title;
        $news->delete();

        ActivityLog::record('deleted', 'news', "Noticia '{$title}' eliminada.");

        return redirect()->route('admin.news.index')
            ->with('success', 'Noticia eliminada.');
    }
}