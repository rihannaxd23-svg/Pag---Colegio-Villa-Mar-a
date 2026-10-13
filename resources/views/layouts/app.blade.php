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
            background: radial-gradient(circle at 18% 22%, rgba(70, 117, 255, .12), transparent 24%),
                        radial-gradient(circle at 82% 76%, rgba(237, 28, 36, .11), transparent 24%),
                        radial-gradient(circle at 50% 42%, rgba(237, 28, 36, .18), transparent 35%),
                        linear-gradient(145deg, #061142 0%, #0a1b63 58%, #071344 100%);
            background-size: 130% 130%, 130% 130%, 100% 100%, 170% 170%;
            animation: vmLoaderBackground 12s ease-in-out infinite alternate;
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
            animation: vmLoaderStars 14s linear infinite;
        }
        #vm-preloader::after {
            content: '';
            position: absolute;
            width: min(82vw, 740px);
            aspect-ratio: 1;
            border: 1px solid rgba(255, 255, 255, .10);
            border-radius: 50%;
            box-shadow: 0 0 0 90px rgba(255, 255, 255, .025), 0 0 0 180px rgba(255, 255, 255, .018), 0 0 90px rgba(94, 135, 255, .10);
            pointer-events: none;
            animation: vmLoaderOrbit 15s ease-in-out infinite;
        }
        .vm-loader-content {
            position: relative;
            z-index: 1;
            isolation: isolate;
            display: flex;
            flex-direction: column;
            align-items: center;
            width: min(100%, 470px);
            text-align: center;
        }
        .vm-loader-content::before {
            content: '';
            position: absolute;
            z-index: -1;
            top: 52px;
            left: 50%;
            width: 360px;
            height: 360px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(237, 28, 36, .16) 0%, rgba(89, 122, 255, .12) 28%, transparent 68%);
            transform: translateX(-50%);
            filter: blur(3px);
            animation: vmLoaderHalo 5.5s ease-in-out infinite alternate;
            pointer-events: none;
        }
        .vm-loader-badge {
            position: relative;
            overflow: hidden;
            margin-bottom: 1.65rem;
            padding: .42rem .85rem;
            border: 1px solid rgba(255, 255, 255, .22);
            border-radius: 999px;
            background: rgba(255, 255, 255, .07);
            color: #f9b7ba;
            font-size: .64rem;
            font-weight: 800;
            letter-spacing: .23em;
            box-shadow: inset 0 1px rgba(255, 255, 255, .16), 0 8px 22px rgba(0, 0, 0, .12);
            animation: vmLoaderBadgePulse 3.6s ease-in-out infinite;
        }
        .vm-loader-badge::after {
            content: '';
            position: absolute;
            inset: -50% auto -50% -36%;
            width: 28%;
            transform: skewX(-22deg);
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .42), transparent);
            animation: vmLoaderBadgeSweep 4.8s ease-in-out infinite;
        }
        .vm-loader-mark {
            position: relative;
            isolation: isolate;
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
            animation: vmLoaderMarkFloat 4.8s ease-in-out infinite;
        }
        .vm-loader-mark::before {
            content: '';
            position: absolute;
            inset: -14px;
            z-index: -1;
            padding: 2px;
            border-radius: 49px;
            background: conic-gradient(from 0deg, transparent 0 18%, rgba(255, 105, 112, .9) 25%, transparent 33% 56%, rgba(113, 157, 255, .88) 64%, transparent 72%);
            -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            filter: drop-shadow(0 0 8px rgba(237, 28, 36, .25));
            animation: vmLoaderMarkOrbit 7s linear infinite;
            pointer-events: none;
        }
        .vm-loader-mark::after {
            content: '';
            position: absolute;
            inset: -7px;
            border: 1px solid rgba(237, 28, 36, .3);
            border-radius: 41px;
            box-shadow: 0 0 18px rgba(237, 28, 36, .12);
            pointer-events: none;
            animation: vmLoaderFrameBreath 4.8s ease-in-out infinite;
        }
        .vm-loader-shield {
            position: relative;
            display: block;
            width: 104px;
            height: 120px;
            overflow: hidden;
            transform: rotate(4deg);
            animation: vmLoaderShieldBreathe 3.6s ease-in-out infinite;
        }
        .vm-loader-shield img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: drop-shadow(0 7px 12px rgba(0, 0, 0, .20));
        }
        .vm-loader-shield::after {
            content: '';
            position: absolute;
            z-index: 2;
            top: -24%;
            bottom: -24%;
            left: -75%;
            width: 34%;
            transform: skewX(-20deg);
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .52), transparent);
            mix-blend-mode: screen;
            animation: vmLoaderShieldSweep 4s ease-in-out infinite;
            pointer-events: none;
        }
        .vm-loader-rule {
            width: 34px;
            height: 3px;
            margin-bottom: 1.1rem;
            border-radius: 999px;
            background: linear-gradient(90deg, #ed1c24, #ff9ca1, #ed1c24);
            background-size: 200% 100%;
            box-shadow: 0 0 12px rgba(237, 28, 36, .5);
            animation: vmLoaderRuleGlow 2.8s ease-in-out infinite;
        }
        .vm-loader-title {
            margin: 0;
            font-size: clamp(1.6rem, 5vw, 2.5rem);
            font-weight: 900;
            line-height: 1.12;
            letter-spacing: -.035em;
            text-shadow: 0 6px 28px rgba(0, 0, 0, .2);
            background: linear-gradient(105deg, #fff 22%, #ffd4d6 50%, #fff 76%);
            background-size: 220% 100%;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: vmLoaderTitleSheen 6s ease-in-out infinite;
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
            position: relative;
            width: min(100%, 250px);
            height: 4px;
            margin-top: 2rem;
            overflow: hidden;
            border-radius: 999px;
            background: rgba(255, 255, 255, .20);
            box-shadow: inset 0 1px 1px rgba(0, 0, 0, .18), 0 0 20px rgba(96, 165, 250, .12);
        }
        .vm-loader-progress::after {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            width: 56px;
            left: -70px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .7), transparent);
            transform: skewX(-20deg);
            animation: vmLoaderProgressSweep 2.4s ease-in-out infinite;
        }
        #preloader-bar {
            position: relative;
            width: 100%;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #ed1c24, #ff7a80);
            transform-origin: left center;
            box-shadow: 0 0 14px rgba(255, 122, 128, .7);
        }
        #preloader-bar::after {
            content: '';
            position: absolute;
            top: 50%;
            right: 0;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #ffd4d6;
            box-shadow: 0 0 7px #fff, 0 0 15px rgba(255, 86, 95, .95);
            transform: translate(45%, -50%);
            animation: vmLoaderProgressDot 1.4s ease-in-out infinite;
        }
        .vm-loader-caption {
            margin: .75rem 0 0;
            color: #aebce1;
            font-size: .68rem;
            letter-spacing: .06em;
            animation: vmLoaderCaptionPulse 2.2s ease-in-out infinite;
        }
        @keyframes vmLoaderBackground {
            from { background-position: 0% 0%, 100% 100%, center, 0% 50%; }
            to { background-position: 20% 16%, 78% 82%, center, 100% 50%; }
        }
        @keyframes vmLoaderHalo {
            from { transform: translateX(-50%) scale(.86); opacity: .55; }
            to { transform: translateX(-50%) scale(1.1); opacity: 1; }
        }
        @keyframes vmLoaderBadgePulse {
            0%, 100% { transform: translateY(0); border-color: rgba(255, 255, 255, .22); }
            50% { transform: translateY(-2px); border-color: rgba(255, 185, 188, .42); }
        }
        @keyframes vmLoaderBadgeSweep {
            0%, 50% { left: -36%; }
            78%, 100% { left: 118%; }
        }
        @keyframes vmLoaderStars {
            from { background-position: 0 0; }
            to { background-position: 56px 56px; }
        }
        @keyframes vmLoaderOrbit {
            0%, 100% { transform: scale(.96); opacity: .55; }
            50% { transform: scale(1.04); opacity: .9; }
        }
        @keyframes vmLoaderMarkFloat {
            0%, 100% { transform: translateY(0) rotate(-4deg); box-shadow: 0 24px 60px rgba(0, 0, 0, .22), inset 0 1px rgba(255, 255, 255, .18); }
            50% { transform: translateY(-8px) rotate(-2deg); box-shadow: 0 31px 75px rgba(0, 0, 0, .31), inset 0 1px rgba(255, 255, 255, .25); }
        }
        @keyframes vmLoaderMarkOrbit { to { transform: rotate(360deg); } }
        @keyframes vmLoaderFrameBreath {
            0%, 100% { transform: scale(.98); opacity: .5; }
            50% { transform: scale(1.03); opacity: .95; }
        }
        @keyframes vmLoaderShieldBreathe {
            0%, 100% { transform: rotate(4deg) scale(1); }
            50% { transform: rotate(4deg) scale(1.035); }
        }
        @keyframes vmLoaderShieldSweep {
            0%, 48% { left: -75%; opacity: 0; }
            58% { opacity: .8; }
            82%, 100% { left: 145%; opacity: 0; }
        }
        @keyframes vmLoaderRuleGlow {
            0%, 100% { background-position: 0% 50%; transform: scaleX(.88); opacity: .75; }
            50% { background-position: 100% 50%; transform: scaleX(1.12); opacity: 1; }
        }
        @keyframes vmLoaderTitleSheen {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        @keyframes vmLoaderProgressSweep {
            0%, 30% { left: -70px; opacity: 0; }
            42% { opacity: .9; }
            72%, 100% { left: calc(100% + 20px); opacity: 0; }
        }
        @keyframes vmLoaderProgressDot {
            0%, 100% { transform: translate(45%, -50%) scale(.72); opacity: .65; }
            50% { transform: translate(45%, -50%) scale(1.2); opacity: 1; }
        }
        @keyframes vmLoaderCaptionPulse {
            0%, 100% { opacity: .62; }
            50% { opacity: 1; }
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
                    <img src="{{ asset('images/escudo-villamaria.png') }}" alt="Escudo Colegio Villa María" width="195" height="210">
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
