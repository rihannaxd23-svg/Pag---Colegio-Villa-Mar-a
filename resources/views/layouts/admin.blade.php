<!DOCTYPE html>
<html lang="es" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Panel de Control') - Colegio Villa María</title>

    <!-- Favicon dinámico con cache-buster -->
    @php $adminFavicon = \App\Models\SiteSetting::get('favicon'); @endphp
    @if($adminFavicon)
        <link rel="icon" type="image/png" href="{{ $adminFavicon }}?v={{ time() }}">
        <link rel="shortcut icon" href="{{ $adminFavicon }}?v={{ time() }}">
        <link rel="apple-touch-icon" href="{{ $adminFavicon }}?v={{ time() }}">
    @else
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v={{ time() }}">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v={{ time() }}">
    @endif

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/admin.js'])
    <style>
        @media (min-width: 768px) {
            .admin-shell { height: 100vh; overflow: hidden; }
            .admin-sidebar { position: sticky; top: 0; height: 100vh; min-height: 0; max-height: 100vh; overflow: hidden; }
            .admin-sidebar-body { display: flex; flex: 1 1 auto; flex-direction: column; min-height: 0; }
            .admin-brand, .admin-userbar { flex: 0 0 auto; }
            .admin-nav {
                flex: 1 1 auto;
                min-height: 0;
                overflow-y: scroll;
                overscroll-behavior: contain;
                scrollbar-width: thin;
                scrollbar-color: rgba(255, 255, 255, .45) rgba(255, 255, 255, .08);
            }
            .admin-nav::-webkit-scrollbar { width: 8px; }
            .admin-nav::-webkit-scrollbar-track { background: rgba(255, 255, 255, .08); }
            .admin-nav::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, .45); border-radius: 999px; }
            .admin-main { height: 100vh; min-height: 0; overflow-y: auto; }
        }
    </style>
</head>
<body class="admin-shell min-h-full bg-slate-50 font-sans text-slate-800 antialiased flex flex-col md:flex-row selection:bg-vm-red selection:text-white">
    
    <!-- Sidebar Navigation (Oscuro institucional con item activo en ROJO) -->
    <aside class="admin-sidebar w-full md:w-64 bg-vm-blue border-r border-vm-blue-dark shrink-0 flex flex-col">
        <div class="admin-sidebar-body">
            <!-- Brand -->
            @php
                $adminSidebarLogo = \App\Models\SiteSetting::get('logo_navbar') ?: asset('images/logo-villamaria.png');
            @endphp
            <div class="admin-brand h-20 flex items-center gap-3 px-5 border-b border-white/10 bg-vm-blue-dark/60">
                <span class="relative block shrink-0 overflow-hidden" style="width:50px; height:56px;">
                    <img src="{{ $adminSidebarLogo }}"
                         alt="Escudo Colegio Villa María"
                         style="position:absolute; width:105px; height:105px; max-width:none; left:-4px; top:-24px; object-fit:contain;">
                </span>
                <div class="flex flex-col">
                    <span class="font-extrabold text-sm text-white tracking-tight leading-tight">Colegio Villa María</span>
                    <span class="text-xs text-slate-300 font-medium">Panel de Administración</span>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="admin-nav p-4 space-y-1 text-sm font-medium">
                <!-- Dashboard (Todos los roles) -->
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard</span>
                </a>

                @if(auth()->user()->isAdmin())
                <!-- Configuración & Gestión Institucional (Solo Super Admin) -->
                <div class="pt-4 pb-1 px-3 text-[11px] font-mono font-bold text-slate-400 uppercase tracking-widest">
                    Configuración del Sitio
                </div>

                <a href="{{ route('admin.settings.identity') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.settings.identity*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Identidad & Marca</span>
                </a>

                <a href="{{ route('admin.settings.navbar') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.settings.navbar*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <span>Header / Menú</span>
                </a>

                <a href="{{ route('admin.settings.hero') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.settings.hero*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>Hero de Inicio</span>
                </a>

                <a href="{{ route('admin.settings.welcome') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.settings.welcome*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>Bienvenida Personal</span>
                </a>

                <a href="{{ route('admin.settings.testimonials') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.settings.testimonials*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    <span>Testimonios</span>
                </a>

                <a href="{{ route('admin.settings.cta') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.settings.cta*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                    <span>Banner Admisión</span>
                </a>

                <a href="{{ route('admin.settings.admissions') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.settings.admissions*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Pág. Admisión</span>
                </a>

                <a href="{{ route('admin.settings.academy') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.settings.academy*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    <span>Pág. Academia</span>
                </a>

                <a href="{{ route('admin.settings.institutional') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.settings.institutional*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <span>Pág. Conócenos</span>
                </a>

                <a href="{{ route('admin.settings.banners') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.settings.banners*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Banners de Subpáginas</span>
                </a>

                <a href="{{ route('admin.settings.contact') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.settings.contact*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span>Contacto & Redes</span>
                </a>

                <a href="{{ route('admin.settings.footer') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.settings.footer*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>
                    <span>Pie de Página</span>
                </a>
                @endif

                @if(auth()->user()->hasRole('content-editor'))
                <!-- Contenidos & Comunidad (Content Editor & Super Admin) -->
                <div class="pt-4 pb-1 px-3 text-[11px] font-mono font-bold text-slate-400 uppercase tracking-widest">
                    Contenidos & Comunidad
                </div>

                <a href="{{ route('admin.teachers.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.teachers.*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>Plana Docente</span>
                </a>

                <a href="{{ route('admin.history.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.history.*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Historia & Timeline</span>
                </a>

                <a href="{{ route('admin.facilities.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.facilities.*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <span>Infraestructura</span>
                </a>

                <a href="{{ route('admin.news.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.news.*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    <span>Noticias</span>
                </a>

                <a href="{{ route('admin.events.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.events.*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Eventos</span>
                </a>

                <a href="{{ route('admin.campuses.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.campuses.*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Sedes / Campuses</span>
                </a>

                <a href="{{ route('admin.media-galleries.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.media-galleries.*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Galería Multimedia</span>
                </a>
                @endif

                @if(auth()->user()->hasRole('academic-coordinator'))
                <!-- Académico y Extracurricular (Academic Coordinator & Super Admin) -->
                <div class="pt-4 pb-1 px-3 text-[11px] font-mono font-bold text-slate-400 uppercase tracking-widest">
                    Académico & Admisión
                </div>

                <a href="{{ route('admin.education-levels.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.education-levels.*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                    <span>Niveles Educativos</span>
                </a>

                <a href="{{ route('admin.workshops.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.workshops.*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Talleres & Deportes</span>
                </a>

                <a href="{{ route('admin.academy.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.academy.*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    <span>Academia Villa María</span>
                </a>

                <a href="{{ route('admin.admissions.index') }}" class="flex items-center justify-between px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.admissions.*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Admisiones</span>
                    </div>
                    @if (($pendingCount ?? $pendingAdm ?? 0) > 0)
                        <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-vm-red text-white border border-slate-200">{{ $pendingCount ?? $pendingAdm }}</span>
                    @endif
                </a>
                @endif

                @if(auth()->user()->hasRole('academic-coordinator,content-editor'))
                <!-- Atención al Usuario (Todos los administradores autorizados) -->
                <div class="pt-4 pb-1 px-3 text-[11px] font-mono font-bold text-slate-400 uppercase tracking-widest">
                    Atención al Usuario
                </div>

                <a href="{{ route('admin.contact-messages.index') }}" class="flex items-center justify-between px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.contact-messages.*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Mensajes</span>
                    </div>
                    @if (($unreadMsg ?? 0) > 0)
                        <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-amber-400 text-slate-950">{{ $unreadMsg }}</span>
                    @endif
                </a>
                @endif

                @if(auth()->user()->isAdmin())
                <!-- Sistema & Accesos (Solo Super Admin) -->
                <div class="pt-4 pb-1 px-3 text-[11px] font-mono font-bold text-slate-400 uppercase tracking-widest">
                    Sistema & Accesos
                </div>

                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('admin.users.*') ? 'bg-vm-red text-white shadow-md font-bold' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <span>Usuarios & Roles</span>
                </a>
                @endif
            </nav>
        </div>

        <!-- User Profile Bottom -->
        <div class="admin-userbar p-4 border-t border-slate-200 bg-[#001433]/90">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 truncate">
                    <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-9 h-9 rounded-full object-cover border border-slate-200">
                    <div class="truncate">
                        <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-slate-300 truncate">{{ auth()->user()->role?->name ?? 'Administrador' }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" title="Cerrar sesión" class="p-2 text-slate-300 hover:text-white hover:bg-white/10 rounded-lg transition-colors cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Area (Tema Claro) -->
    <div class="admin-main flex-1 flex flex-col min-w-0 bg-slate-50 overflow-y-auto">
        <!-- Topbar Blanco con Borde Sutil -->
        <header class="admin-topbar h-20 bg-white border-b border-slate-200 px-6 sm:px-8 flex items-center justify-between sticky top-0 z-40 shadow-xs">
            <div class="flex items-center gap-4">
                <h1 class="text-xl font-black text-slate-900 tracking-tight">@yield('header', 'Panel Administrativo')</h1>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ url('/') }}" target="_blank" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-100 text-xs font-bold text-slate-700 hover:text-slate-900 hover:bg-slate-200 transition-colors border border-slate-200 shadow-xs">
                    <svg class="w-4 h-4 text-vm-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <span>Ver Sitio Web</span>
                </a>
            </div>
        </header>

        <!-- Flash Notifications -->
        <div class="admin-content p-6 sm:p-8 max-w-7xl w-full mx-auto space-y-6">
            @if (session('success'))
                <div class="flex items-center gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm shadow-xs animate-fade-in">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="flex items-center gap-3 p-4 rounded-xl bg-slate-50 border border-red-200 text-red-800 text-sm shadow-xs">
                    <svg class="w-5 h-5 text-vm-red shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-xl bg-slate-50 border border-red-200 text-red-800 text-sm space-y-1 shadow-xs">
                    <p class="font-bold flex items-center gap-2">
                        <svg class="w-4 h-4 text-vm-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Por favor corrige los siguientes errores:
                    </p>
                    <ul class="list-disc list-inside text-xs text-red-700 space-y-0.5 pl-2">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Main Page Content -->
            @yield('content')
        </div>
    </div>

    <!-- Script de Previsualización Dinámica de Imágenes -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('input[type="file"][data-preview]').forEach(input => {
                input.addEventListener('change', function(e) {
                    const previewId = this.getAttribute('data-preview');
                    const previewEl = document.getElementById(previewId);
                    if (!previewEl) return;

                    const file = this.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(evt) {
                            previewEl.src = evt.target.result;
                            previewEl.classList.remove('hidden');
                        };
                        reader.readAsDataURL(file);
                    }
                });
            });
        });
    </script>
</body>
</html>
