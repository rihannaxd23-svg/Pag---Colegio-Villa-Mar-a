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
    <style>
        #vm-preloader {
            position: fixed;
            inset: 0;
            z-index: 10000;
            display: grid;
            place-items: center;
            overflow: hidden;
            padding: 1.5rem;
            color: #fff;
            background: radial-gradient(circle at 50% 42%, rgba(237, 28, 36, .18), transparent 35%),
                        linear-gradient(145deg, #061142 0%, #0a1b63 58%, #071344 100%);
        }
        #vm-preloader::before {
            content: '';
            position: absolute;
            inset: 0;
            opacity: .28;
            background-image: radial-gradient(rgba(255, 255, 255, .34) 1px, transparent 1px);
            background-size: 28px 28px;
            mask-image: radial-gradient(circle at center, #000 15%, transparent 75%);
            pointer-events: none;
        }
        #vm-preloader::after {
            content: '';
            position: absolute;
            width: min(82vw, 740px);
            aspect-ratio: 1;
            border: 1px solid rgba(255, 255, 255, .10);
            border-radius: 50%;
            box-shadow: 0 0 0 90px rgba(255, 255, 255, .025), 0 0 0 180px rgba(255, 255, 255, .018);
            pointer-events: none;
        }
        .vm-loader-content {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            width: min(100%, 470px);
            text-align: center;
        }
        .vm-loader-badge {
            margin-bottom: 1.65rem;
            padding: .42rem .85rem;
            border: 1px solid rgba(255, 255, 255, .22);
            border-radius: 999px;
            background: rgba(255, 255, 255, .07);
            color: #f9b7ba;
            font-size: .64rem;
            font-weight: 800;
            letter-spacing: .23em;
        }
        .vm-loader-mark {
            position: relative;
            display: grid;
            place-items: center;
            width: 154px;
            height: 154px;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(255, 255, 255, .24);
            border-radius: 36px;
            background: linear-gradient(145deg, rgba(255, 255, 255, .16), rgba(255, 255, 255, .04));
            box-shadow: 0 24px 60px rgba(0, 0, 0, .22), inset 0 1px rgba(255, 255, 255, .18);
            transform: rotate(-4deg);
        }
        .vm-loader-mark::after {
            content: '';
            position: absolute;
            inset: -9px;
            border: 1px solid rgba(237, 28, 36, .42);
            border-radius: 43px;
            transform: rotate(8deg);
            pointer-events: none;
        }
        .vm-loader-shield {
            position: relative;
            display: block;
            width: 112px;
            height: 132px;
            overflow: hidden;
            transform: rotate(4deg);
        }
        .vm-loader-shield img {
            position: absolute;
            top: -54px;
            left: -18px;
            width: 245px;
            height: 245px;
            max-width: none;
            object-fit: contain;
            filter: drop-shadow(0 7px 12px rgba(0, 0, 0, .20));
        }
        .vm-loader-rule {
            width: 34px;
            height: 3px;
            margin-bottom: 1.1rem;
            border-radius: 999px;
            background: #ed1c24;
        }
        .vm-loader-title {
            margin: 0;
            font-size: clamp(1.6rem, 5vw, 2.5rem);
            font-weight: 900;
            line-height: 1.12;
            letter-spacing: -.035em;
        }
        .vm-loader-subtitle {
            margin: .65rem 0 0;
            color: #c8d3ef;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .16em;
            text-transform: uppercase;
        }
        .vm-loader-progress {
            width: min(100%, 250px);
            height: 4px;
            margin-top: 2rem;
            overflow: hidden;
            border-radius: 999px;
            background: rgba(255, 255, 255, .20);
        }
        #preloader-bar {
            width: 100%;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #ed1c24, #ff7a80);
            transform-origin: left center;
        }
        .vm-loader-caption {
            margin: .75rem 0 0;
            color: #aebce1;
            font-size: .68rem;
            letter-spacing: .06em;
        }
        @media (prefers-reduced-motion: reduce) {
            #vm-preloader { display: none !important; }
        }
    </style>
</head>
<body class="min-h-full flex flex-col font-sans text-slate-800 antialiased bg-slate-50 selection:bg-vm-red selection:text-white relative overflow-x-hidden">
    <!-- Pantalla de bienvenida: por encima de los controles flotantes mientras carga. -->
    <div id="vm-preloader" role="status" aria-label="Cargando Colegio Villa María">
        <div class="vm-loader-content">
            <span class="vm-loader-badge">BIENVENIDOS A VILLA MARÍA</span>
            <div id="preloader-logo" class="vm-loader-mark">
                <span class="vm-loader-shield">
                    <img src="{{ asset('images/logo-villamaria.png') }}" alt="Escudo Colegio Villa María" width="245" height="245">
                </span>
            </div>
            <div class="vm-loader-rule" aria-hidden="true"></div>
            <div id="preloader-text">
                <h2 class="vm-loader-title">Colegio Villa María</h2>
                <p class="vm-loader-subtitle">Excelencia y valores · Barranca</p>
            </div>
            <div class="vm-loader-progress" aria-hidden="true">
                <div id="preloader-bar"></div>
            </div>
            <p class="vm-loader-caption">Preparando tu experiencia...</p>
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
