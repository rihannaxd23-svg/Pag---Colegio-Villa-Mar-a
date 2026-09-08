<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50 scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', $title ?? \App\Models\SiteSetting::get('school_name', 'Colegio Villa María')) - Excelencia y Valores</title>

    @php $faviconUrl = \App\Models\SiteSetting::get('favicon'); @endphp
    @if($faviconUrl)
        {{-- Favicon configurado desde el panel admin con cache-buster --}}
        <link rel="icon"             type="image/png" sizes="32x32" href="{{ $faviconUrl }}?v={{ time() }}">
        <link rel="shortcut icon"                         href="{{ $faviconUrl }}?v={{ time() }}">
        <link rel="apple-touch-icon" sizes="180x180"      href="{{ $faviconUrl }}?v={{ time() }}">
    @else
        {{-- Fallback a los assets estáticos generados en public/ --}}
        <link rel="icon"             type="image/x-icon"  href="{{ asset('favicon.ico') }}?v={{ time() }}">
        <link rel="shortcut icon"                         href="{{ asset('favicon.ico') }}?v={{ time() }}">
        <link rel="icon"             type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v={{ time() }}">
        <link rel="apple-touch-icon" sizes="180x180"      href="{{ asset('apple-touch-icon.png') }}?v={{ time() }}">
    @endif

    <!-- Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- GSAP & ScrollTrigger via CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <!-- Swiper.js via CDN (Slider Hero & Galerías) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex flex-col font-sans text-slate-800 antialiased bg-slate-50 selection:bg-vm-red selection:text-white relative overflow-x-hidden">
       <!-- Preloader de Bienvenida Premium -->
    <div id="vm-preloader" class="fixed inset-0 z-[9999] flex flex-col items-center justify-center text-slate-900 transition-opacity duration-700 pointer-events-auto bg-gradient-to-b from-white via-blue-50 to-white">
        <div class="flex flex-col items-center space-y-6">
            <div id="preloader-logo" class="relative flex items-center justify-center">
                <div class="absolute -inset-16 bg-vm-red/20 rounded-full blur-3xl opacity-70 animate-pulse pointer-events-none"></div>
                <img src="{{ asset('images/logo-villamaria.png') }}" alt="Escudo Colegio Villa María" class="relative w-56 h-56 sm:w-64 sm:h-64 object-contain drop-shadow-xl">
            </div>
            <div id="preloader-text" class="text-center space-y-2">
                <h2 class="text-2xl font-black uppercase tracking-widest text-vm-red">Colegio Villa María</h2>
                <p class="text-xs uppercase tracking-widest text-slate-500 font-bold">Excelencia y Valores • Barranca</p>
            </div>
            <div class="w-48 h-1 bg-slate-200 rounded-full overflow-hidden">
                <div id="preloader-bar" class="w-full h-full bg-gradient-to-r from-vm-red via-red-400 to-vm-red origin-left"></div>
            </div>
        </div>
    </div>
    <!-- Toasts Flotantes Globales -->
    <div id="toast-container" class="fixed top-24 right-4 sm:right-6 z-50 flex flex-col gap-3 max-w-md w-full pointer-events-none">
        @if (session('success'))
            <div data-toast class="toast-animate-in pointer-events-auto p-4 rounded-2xl bg-emerald-950/95 border border-emerald-500/40 text-emerald-100 shadow-2xl backdrop-blur-md flex items-start justify-between gap-3">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <div class="space-y-0.5">
                        <p class="text-xs font-bold uppercase tracking-wider text-emerald-400">¡Operación Exitosa!</p>
                        <p class="text-sm text-emerald-200 leading-snug">{{ session('success') }}</p>
                    </div>
                </div>
                <button type="button" data-dismiss-toast class="text-emerald-400 hover:text-white p-1 rounded-lg hover:bg-emerald-900/50 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div data-toast class="toast-animate-in pointer-events-auto p-4 rounded-2xl bg-red-950/95 border border-red-500/40 text-red-100 shadow-2xl backdrop-blur-md flex items-start justify-between gap-3">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-xl bg-red-500/20 text-red-400 flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="space-y-0.5">
                        <p class="text-xs font-bold uppercase tracking-wider text-red-400">Atención</p>
                        <p class="text-sm text-red-200 leading-snug">{{ session('error') }}</p>
                    </div>
                </div>
                <button type="button" data-dismiss-toast class="text-red-400 hover:text-white p-1 rounded-lg hover:bg-red-900/50 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif
    </div>

    <!-- Navbar Reutilizable -->
    <x-navbar />

    <!-- Contenido Principal -->
    <main class="flex-grow w-full">
        @if (isset($slot) && !empty((string)$slot))
            {{ $slot }}
        @else
            @yield('content')
        @endif
    </main>

    <!-- Footer Reutilizable -->
    <x-footer />

    <!-- Botón Flotante de WhatsApp -->
    <x-whatsapp-button />
</body>
</html>
