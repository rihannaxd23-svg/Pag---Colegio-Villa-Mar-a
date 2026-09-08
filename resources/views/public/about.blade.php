@extends('layouts.app')
@section('title', 'Conócenos — Historia, Misión y Valores')
@section('content')
    <x-breadcrumbs :items="['Conócenos' => '']" />
        <!-- Header Banner Estandarizado -->
    @php
        $bannerSetting = $siteSettings['banner_about']->value ?? ($settings['banner_about']->value ?? null);
        $bgUrl = $bannerSetting
            ? (str_starts_with($bannerSetting, 'http') ? $bannerSetting : asset('storage/' . $bannerSetting))
            : ($bannerImage?->image_url ?? 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1920&q=80');
        $headerBadge = $siteSettings['about_banner_badge']->value ?? ($settings['about_banner_badge']->value ?? 'Nuestra Identidad & Trayectoria');
        $headerTitle = $siteSettings['about_banner_title']->value ?? ($settings['about_banner_title']->value ?? 'Conócenos');
        $headerDesc  = $siteSettings['about_banner_desc']->value ?? ($settings['about_banner_desc']->value ?? 'Más de 50 años liderando la formación integral, humana y académica de generaciones comprometidas con el Perú.');
    @endphp
    <x-banner-header 
        :title="$headerTitle"
        :badge="$headerBadge"
        :description="$headerDesc"
        :bg-url="$bgUrl"
        :bg-alt="$bannerImage?->title ?? $headerTitle"
    />

    <!-- Misión y Visión -->
    <section class="py-20 bg-vm-blue-light text-slate-900 border-b border-slate-100 relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-blue-vivid/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-[450px] h-[450px] bg-vm-blue-light/30 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="vm-card p-8 sm:p-10 space-y-5 reveal delay-100">
                    <div class="vm-icon-badge vm-icon-red"><x-heroicon-o-flag class="w-6 h-6" /></div>
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-bold text-vm-red tracking-tight">{{ $siteSettings['mission_title']->value ?? 'Nuestra Misión' }}</h2>
                        <p class="text-slate-600 text-base leading-relaxed mt-3">{{ $siteSettings['mission_text']->value ?? 'Formar estudiantes líderes con sólida formación científica, humanista y cristiana, capaces de transformar su entorno con pensamiento crítico, principios éticos y vocación de servicio.' }}</p>
                    </div>
                </div>
                <div class="vm-card p-8 sm:p-10 space-y-5 reveal delay-200 border-t-4 border-t-vm-blue bg-gradient-to-br from-white to-vm-blue-light/20">
                    <div class="vm-icon-badge vm-icon-blue"><x-heroicon-o-eye class="w-6 h-6" /></div>
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-bold text-vm-red tracking-tight">{{ $siteSettings['vision_title']->value ?? 'Nuestra Visión' }}</h2>
                        <p class="text-slate-600 text-base leading-relaxed mt-3">{{ $siteSettings['vision_text']->value ?? 'Ser reconocidos como una institución educativa referente a nivel nacional por nuestra excelencia académica, innovación pedagógica y egresados íntegros que construyen el futuro.' }}</p>
                    </div>
                </div>
            </div>

            <!-- Valores -->
            <div class="mt-20 reveal">
                <div class="text-center max-w-3xl mx-auto space-y-3 mb-12">
                    <span class="vm-section-label">Fundamentos Éticos</span>
                    <h3 class="text-2xl sm:text-3xl font-bold text-vm-red tracking-tight">Valores Institucionales</h3>
                </div>
                @php
                    $valuesList = $siteSettings['values_items']->value ?? [
                        ['title' => 'Excelencia', 'description' => 'Superación constante', 'icon' => 'sparkles'],
                        ['title' => 'Fe y Ética', 'description' => 'Principios cristianos', 'icon' => 'shield-check'],
                        ['title' => 'Solidaridad', 'description' => 'Compromiso social', 'icon' => 'heart'],
                        ['title' => 'Disciplina', 'description' => 'Orden y constancia', 'icon' => 'clock'],
                        ['title' => 'Innovación', 'description' => 'Creatividad STEAM', 'icon' => 'light-bulb'],
                        ['title' => 'Liderazgo', 'description' => 'Iniciativa y empatía', 'icon' => 'arrow-trending-up'],
                    ];
                    $valuesList = is_array($valuesList) ? $valuesList : [];
                @endphp
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                    @foreach($valuesList as $val)
                    <div class="vm-card p-5 text-center space-y-3 flex flex-col items-center">
                        <div class="vm-icon-badge vm-icon-blue">
                            <x-heroicon-o-sparkles class="w-5 h-5" />
                        </div>
                        <h4 class="font-bold text-vm-red text-sm">{{ $val['title'] ?? '' }}</h4>
                        <p class="text-[11px] text-slate-500">{{ $val['description'] ?? '' }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Línea de Tiempo -->
    <section class="py-24 bg-vm-blue-vivid/[0.06] text-slate-900 border-b border-slate-200 relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-blue-vivid/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-[450px] h-[450px] bg-vm-blue-light/30 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto space-y-3 mb-16 reveal">
                <span class="vm-section-label">Nuestra Trayectoria</span>
                <h2 class="text-3xl sm:text-5xl font-bold text-vm-red tracking-tight">Historia del Colegio</h2>
                <p class="text-slate-600 text-base sm:text-lg">Un camino de vocación, crecimiento y trascendencia educativa.</p>
            </div>
            <div class="relative border-l-2 border-slate-200 max-w-3xl mx-auto space-y-12 pl-6 sm:pl-10">
                @forelse($history as $index => $item)
                    <div class="relative group reveal delay-{{ min(($index + 1) * 100, 500) }}">
                        <!-- Círculo del Timeline -->
                        <div class="absolute -left-[31px] sm:-left-[47px] top-1.5 w-6 h-6 rounded-full bg-white border-4 border-vm-red group-hover:scale-125 transition-transform shadow-md"></div>
                        
                        <!-- Tarjeta del Hito -->
                        <div class="vm-card p-6 sm:p-8 space-y-3">
                            <span class="vm-badge">{{ $item->year_label }}</span>
                            <h3 class="text-xl sm:text-2xl font-bold text-vm-red tracking-tight">{{ $item->title }}</h3>
                            <p class="text-slate-600 text-sm leading-relaxed">{{ $item->description }}</p>
                            @if($item->image_url)
                                <div class="mt-4 rounded-xl overflow-hidden h-48 border border-slate-100 shadow-sm">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                                </div>
                            @endif

                        </div>
                    </div>
                @empty
                    <p class="text-slate-400 text-center py-8">Hitos históricos en edición.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Nuestra Comunidad -->
    <section class="py-24 bg-vm-blue-light text-slate-900 relative overflow-hidden">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-vm-blue-vivid/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-[450px] h-[450px] bg-vm-blue-light/30 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-6 reveal-left">
                    <span class="vm-section-label">{{ $siteSettings['about_community_badge'] ?? 'Familia Villa María' }}</span>
                    <h2 class="text-3xl sm:text-4xl font-bold text-vm-red tracking-tight leading-tight">{{ $siteSettings['about_community_title'] ?? 'Nuestra Comunidad' }}</h2>
                    <p class="text-slate-600 text-base leading-relaxed">{{ $siteSettings['about_community_desc'] ?? 'Creemos firmemente en la alianza entre la escuela, los padres de familia y los educadores. Juntos creamos un ecosistema formativo cálido, respetuoso y estimulante.' }}</p>
                    <div class="grid grid-cols-2 gap-4 pt-2">
                        <div class="vm-card p-6 space-y-2">
                            <div class="vm-icon-badge vm-icon-red mb-1"><x-heroicon-o-academic-cap class="w-6 h-6" /></div>
                            <p class="text-3xl font-bold text-vm-red">{{ $siteSettings['about_stat_1_number'] ?? '+1,200' }}</p>
                            <p class="text-xs text-slate-500 font-medium">{{ $siteSettings['about_stat_1_label'] ?? 'Estudiantes en formación' }}</p>
                        </div>
                        <div class="vm-card p-6 space-y-2">
                            <div class="vm-icon-badge vm-icon-blue mb-1"><x-heroicon-o-user-group class="w-6 h-6" /></div>
                            <p class="text-3xl font-bold text-vm-red">{{ $siteSettings['about_stat_2_number'] ?? '+60' }}</p>
                            <p class="text-xs text-slate-500 font-medium">{{ $siteSettings['about_stat_2_label'] ?? 'Docentes especialistas' }}</p>
                        </div>
                    </div>
                    <div class="pt-2">
                        <a href="{{ route('teachers') }}" class="px-6 py-3 rounded-xl bg-vm-red text-white text-xs font-bold hover:bg-vm-red-dark transition-colors inline-block shadow-sm">{{ $siteSettings['about_teachers_btn_text'] ?? 'Conoce a nuestros docentes →' }}</a>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 reveal-right">
                    @php
                        $com1 = isset($communityImages) ? $communityImages->get(0) : null;
                        $com2 = isset($communityImages) ? $communityImages->get(1) : null;
                        $com1Url = $com1?->image_url ?? 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=600&q=80';
                        $com2Url = $com2?->image_url ?? 'https://images.unsplash.com/photo-1571260899304-425eee4c7efc?auto=format&fit=crop&w=600&q=80';
                    @endphp
                    <img src="{{ $com1Url }}" alt="{{ $com1?->title ?? 'Comunidad Villa María' }}" class="w-full h-64 object-cover rounded-2xl border border-slate-100 shadow-md">
                    <img src="{{ $com2Url }}" alt="{{ $com2?->title ?? 'Estudiantes en el patio' }}" class="w-full h-64 object-cover rounded-2xl border border-slate-100 shadow-md mt-8">
                </div>
            </div>
        </div>
    </section>
    <x-cta-admission />
@endsection

