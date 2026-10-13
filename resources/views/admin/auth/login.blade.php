<!DOCTYPE html>
<html lang="es" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Acceso Administrativo — Colegio Villa María</title>

    <!-- Favicon dinámico con cache-buster -->
    @php $loginFavicon = \App\Models\SiteSetting::get('favicon'); @endphp
    @if($loginFavicon)
        <link rel="icon" type="image/png" href="{{ $loginFavicon }}?v={{ time() }}">
        <link rel="shortcut icon" href="{{ $loginFavicon }}?v={{ time() }}">
        <link rel="apple-touch-icon" href="{{ $loginFavicon }}?v={{ time() }}">
    @else
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v={{ time() }}">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v={{ time() }}">
    @endif

    <!-- Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex flex-col font-sans text-slate-800 antialiased bg-white selection:bg-vm-red selection:text-white">

    <div class="min-h-screen flex flex-col md:flex-row w-full">
        
        <!-- PANEL IZQUIERDO: Portada Fotográfica y Branding (Oculto en móvil, 50% en desktop) -->
        <div class="hidden md:flex md:w-1/2 relative overflow-hidden flex-col justify-between p-10 lg:p-16 bg-vm-red text-white">
            
            <!-- FOTO DE FONDO DEL CAMPUS CON OVERLAY OSCURO DEGRADADO -->
            <div class="absolute inset-0 z-0">
                @php
                    $loginBgUrl = \App\Models\SiteSetting::get('login_background', 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=85');
                    $loginLogoUrl = \App\Models\SiteSetting::get('login_logo') ?: asset('images/logo-villamaria.png');
                    $loginBadgeText = \App\Models\SiteSetting::get('login_badge_text', 'Portal de Gestión Institucional');
                    $loginTitle = \App\Models\SiteSetting::get('login_title', "Panel de\nAdministración");
                    $loginDescription = \App\Models\SiteSetting::get('login_description', 'Gestiona y administra la información de nuestra comunidad educativa con seguridad, confidencialidad y eficiencia.');
                    $loginCopyrightText = \App\Models\SiteSetting::get('login_copyright_text', 'Colegio Villa María • Paramonga, Perú');
                @endphp
                <img 
                    src="{{ $loginBgUrl }}" 
                    alt="Campus Colegio Villa María" 
                    class="w-full h-full object-cover opacity-35 filter brightness-90"
                >
                <!-- Degradado de transparente arriba a azul oscuro institucional abajo -->
                <div class="absolute inset-0 bg-gradient-to-b from-transparent via-vm-blue/70 to-vm-blue mix-blend-multiply"></div>
                <div class="absolute inset-0 bg-radial from-transparent to-vm-blue/80"></div>
            </div>

            <!-- Esquina Superior Izquierda: Logo y Nombre de Marca -->
            <div class="relative z-10 flex items-center gap-4">
                <span class="vm-brand-logo vm-brand-logo--login" aria-label="Escudo Colegio Villa María">
                    <img src="{{ $loginLogoUrl }}"
                         alt="Escudo Colegio Villa María"
                         width="105" height="105"
                         class="vm-brand-logo__image">
                </span>
                <div class="flex flex-col">
                    <span class="font-black text-xl text-white leading-tight tracking-tight">Villa María</span>
                    <span class="text-xs text-slate-300 uppercase tracking-widest font-mono">Colegio & Academia</span>
                </div>
            </div>

            <!-- Esquina Inferior Izquierda: Título y Descripción del Panel -->
            <div class="relative z-10 space-y-4 max-w-lg">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-slate-200 text-[11px] font-mono tracking-widest text-slate-200 uppercase backdrop-blur-xs">
                    <span class="w-2 h-2 rounded-full bg-vm-red animate-pulse"></span>
                    <span>{{ $loginBadgeText }}</span>
                </div>
                <h1 class="text-3xl lg:text-4xl xl:text-5xl font-black text-white leading-[1.05] tracking-tight">
                    {!! nl2br(e($loginTitle)) !!}
                </h1>
                <p class="text-slate-300 text-sm sm:text-base font-light leading-relaxed">
                    {{ $loginDescription }}
                </p>
                <div class="pt-2 text-xs font-mono text-slate-400">
                    © {{ date('Y') }} {{ $loginCopyrightText }}
                </div>
            </div>
        </div>

        <!-- PANEL DERECHO: Formulario de Autenticación (100% móvil, 50% desktop) -->
        <div class="w-full md:w-1/2 flex items-center justify-center p-6 sm:p-10 lg:p-16 bg-white min-h-screen">
            <div class="w-full max-w-[400px] space-y-8">
                
                <!-- Encabezado Móvil (Solo visible en pantallas pequeñas) -->
                <div class="md:hidden flex items-center gap-3.5">
                    <span class="vm-brand-logo vm-brand-logo--login" aria-label="Escudo Colegio Villa María">
                        <img src="{{ $loginLogoUrl }}"
                             alt="Escudo Colegio Villa María"
                             width="105" height="105"
                             class="vm-brand-logo__image">
                    </span>
                    <div>
                        <span class="font-black text-lg text-vm-red leading-tight block">Villa María</span>
                        <span class="text-[11px] text-slate-500 uppercase tracking-widest font-mono">Panel Administrativo</span>
                    </div>
                </div>

                <!-- Título y Subtítulo del Formulario -->
                <div class="space-y-2">
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                        Bienvenido de nuevo
                    </h2>
                    <p class="text-sm text-slate-600">
                        Ingresa tus <span class="text-vm-red font-semibold">credenciales</span> para acceder.
                    </p>
                </div>

                <!-- Alertas de Sesión y Errores -->
                @if (session('info'))
                    <div class="p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-xs flex items-start gap-3">
                        <svg class="w-4 h-4 text-vm-red shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('info') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="p-4 rounded-xl bg-slate-50 border border-red-200 text-red-700 text-xs flex items-start gap-3">
                        <svg class="w-4 h-4 text-vm-red shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <!-- Formulario de Acceso -->
                <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-5">
                    @csrf

                    <!-- Campo: Correo Institucional -->
                    <div class="space-y-1.5">
                        <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Correo Institucional
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                value="{{ old('email', 'admin@villamaria.edu.pe') }}" 
                                required 
                                autofocus 
                                class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:border-transparent focus:bg-white transition-all"
                                placeholder="usuario@villamaria.edu.pe"
                            >
                        </div>
                    </div>

                    <!-- Campo: Contraseña -->
                    <div class="space-y-1.5">
                        <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Contraseña
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                required 
                                class="w-full pl-10 pr-11 py-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-vm-red focus:border-transparent focus:bg-white transition-all"
                                placeholder="••••••••"
                            >
                            <!-- Botón Mostrar/Ocultar Contraseña -->
                            <button 
                                type="button" 
                                id="togglePasswordBtn" 
                                aria-label="Mostrar u ocultar contraseña"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition-colors focus:outline-none"
                            >
                                <svg id="eyeIcon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg id="eyeSlashIcon" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Fila: Recordarme -->
                    <div class="flex items-center text-xs pt-1">
                        <label class="flex items-center gap-2 cursor-pointer text-slate-600 hover:text-slate-900 select-none">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-vm-red focus:ring-vm-red focus:ring-offset-0">
                            <span>Recordarme</span>
                        </label>
                    </div>

                    <!-- Botón de Envío: Iniciar Sesión -->
                    <button 
                        type="submit" 
                        class="w-full py-3.5 px-6 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white font-black text-xs sm:text-sm uppercase tracking-widest shadow-lg shadow-vm-red/20 hover:shadow-vm-red/30 transition-all transform hover:-translate-y-0.5 cursor-pointer flex items-center justify-center gap-2"
                    >
                        <span>Iniciar Sesión</span>
                        <span class="text-base font-bold">→</span>
                    </button>
                </form>

                <!-- Línea Divisoria y Texto Legal -->
                <div class="pt-4 border-t border-slate-100 text-center space-y-3">
                    <p class="text-xs text-slate-500">
                        Uso exclusivo para personal administrativo de Villa María.
                    </p>
                    <div>
                        <a href="{{ url('/') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-vm-red hover:text-vm-red transition-colors">
                            <span>←</span>
                            <span>Volver al sitio web principal</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <!-- Script Vanilla JS para Mostrar / Ocultar Contraseña -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            const eyeSlashIcon = document.getElementById('eyeSlashIcon');

            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    eyeIcon.classList.toggle('hidden', isPassword);
                    eyeSlashIcon.classList.toggle('hidden', !isPassword);
                });
            }
        });
    </script>
</body>
</html>
