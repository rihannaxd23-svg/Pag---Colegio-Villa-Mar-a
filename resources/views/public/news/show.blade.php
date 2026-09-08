@extends('layouts.app')
@section('title', $article->title . ' — Colegio Villa María')
@section('content')
    <x-breadcrumbs :items="['Noticias' => route('news.index'), $article->title => '']" />
    <article class="py-16 bg-white text-slate-900">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="space-y-4">
                <div class="flex items-center gap-3 text-xs font-semibold">
                    <span class="px-3 py-1 rounded-full bg-vm-blue-vivid/10 text-vm-red uppercase tracking-wider font-bold">{{ $article->category }}</span>
                    <span class="text-slate-400">•</span>
                    <span class="text-slate-500 font-mono">{{ $article->published_at ? $article->published_at->translatedFormat('d \d\e F, Y') : '' }}</span>
                </div>
                <h1 class="text-3xl sm:text-5xl font-black text-slate-900 tracking-tight leading-tight">{{ $article->title }}</h1>
                @if($article->excerpt)<p class="text-lg text-slate-600 font-medium leading-relaxed">{{ $article->excerpt }}</p>@endif
            </div>
            @if($article->image_url)
                <div class="rounded-3xl overflow-hidden border border-slate-200 shadow-xl">
                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full max-h-[500px] object-cover">
                </div>
            @endif
            <div class="prose prose-slate max-w-none text-base text-slate-700 leading-relaxed space-y-6 pt-4">
                {!! nl2br(e($article->content)) !!}
            </div>
            <div class="pt-8 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4">
                <a href="{{ route('news.index') }}" class="text-xs font-bold text-vm-red hover:underline">← Volver a todas las noticias</a>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-slate-500">Compartir:</span>
                    <a href="https://api.whatsapp.com/send?text={{ urlencode(url()->current()) }}" target="_blank" class="p-2 rounded-xl bg-emerald-500 text-white text-xs font-bold hover:bg-emerald-600 transition-colors">WhatsApp</a>
                </div>
            </div>
        </div>
    </article>
    @if(count($relatedNews) > 0)
        <section class="py-16 bg-slate-50 border-t border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h3 class="text-2xl font-black text-slate-900 mb-8">Noticias Relacionadas</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($relatedNews as $item)
                        <article class="bg-white border border-slate-200 rounded-3xl overflow-hidden hover:shadow-lg transition-all p-5 space-y-3">
                            <span class="text-[10px] font-bold text-vm-red uppercase">{{ $item->category }}</span>
                            <h4 class="font-bold text-slate-900 line-clamp-2 hover:text-vm-red"><a href="{{ route('news.show', $item->slug) }}">{{ $item->title }}</a></h4>
                            <p class="text-xs text-slate-500 line-clamp-2">{{ $item->excerpt }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
