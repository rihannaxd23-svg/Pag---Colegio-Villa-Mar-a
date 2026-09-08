@extends('layouts.app')
@section('title', 'Niveles Educativos — Estimulación, Inicial, Primaria y Secundaria')
@section('content')
    <x-breadcrumbs :items="['Niveles Educativos' => '']" />
        <!-- Header Banner Estandarizado -->
    @php
        $bannerSetting = $siteSettings['banner_levels']->value ?? ($settings['banner_levels']->value ?? null);
        $bgUrl = $bannerSetting
            ? (str_starts_with($bannerSetting, 'http') ? $bannerSetting : asset('storage/' . $bannerSetting))
            : ($bannerImage?->image_url ?? 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1920&q=80');
        $headerBadge = $siteSettings['levels_banner_badge']->value ?? ($settings['levels_banner_badge']->value ?? 'Propuesta Curricular');
        $headerTitle = $siteSettings['levels_banner_title']->value ?? ($settings['levels_banner_title']->value ?? 'Niveles Educativos');
        $headerDesc  = $siteSettings['levels_banner_desc']->value ?? ($settings['levels_banner_desc']->value ?? 'Acompañamos el crecimiento de cada estudiante con metodologías adaptadas a cada etapa de su desarrollo humano y académico.');
    @endphp
    <x-banner-header 
        :title="$headerTitle"
        :badge="$headerBadge"
        :description="$headerDesc"
        :bg-url="$bgUrl"
        :bg-alt="$bannerImage?->title ?? $headerTitle"
    />

    <section class="py-20 bg-vm-blue-vivid/[0.06] text-slate-900 relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-blue-vivid/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-[450px] h-[450px] bg-vm-blue-light/30 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20">
            @forelse($levels as $index => $level)
                <div id="{{ Str::slug($level->name) }}" class="vm-card p-8 sm:p-12 reveal">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                        <div class="lg:col-span-5 {{ $index % 2 == 1 ? 'lg:order-last' : '' }}">
                            <div class="rounded-2xl overflow-hidden border border-slate-100 shadow-md relative group">
                                <img src="{{ $level->cover_image_url ?? 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $level->name }}" class="w-full h-80 sm:h-96 object-cover group-hover:scale-105 transition-transform duration-700">
                                <div class="absolute top-4 left-4"><span class="vm-badge vm-badge-solid shadow-sm">Nivel {{ $level->name }}</span></div>
                            </div>
                        </div>
                        <div class="lg:col-span-7 space-y-6">
                            <div>
                                <span class="vm-section-label">{{ $level->subtitle ?? 'Formación Integral' }}</span>
                                <h2 class="text-3xl sm:text-4xl font-bold text-vm-red tracking-tight mt-1">{{ $level->name }}</h2>
                            </div>
                            <p class="text-slate-600 text-base sm:text-lg leading-relaxed">{{ $level->description }}</p>
                            @if(!empty($level->features) && is_array($level->features))
                                <div class="space-y-3 pt-2">
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Características Clave:</h4>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        @foreach($level->features as $feat)
                                            <div class="flex items-center gap-3 text-sm text-slate-700 bg-slate-50/80 p-3.5 rounded-xl border border-slate-100">
                                                <span class="vm-icon-badge vm-icon-red w-6 h-6 text-xs shrink-0 font-bold">✓</span>
                                                <span class="font-medium">{{ $feat }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                            <div class="pt-4 flex flex-wrap gap-4">
                                <a href="{{ route('admissions') }}" class="px-6 py-3 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-bold uppercase tracking-wider transition-colors shadow-sm">Postular a {{ $level->name }}</a>
                                <a href="{{ route('contact') }}" class="px-6 py-3 rounded-xl bg-white border border-slate-200 hover:border-vm-red text-slate-700 hover:text-vm-red text-xs font-bold transition-colors shadow-xs">Solicitar Plan Curricular</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-slate-400 text-center py-12">Niveles en configuración.</p>
            @endforelse
        </div>
    </section>
    <x-cta-admission />
@endsection

