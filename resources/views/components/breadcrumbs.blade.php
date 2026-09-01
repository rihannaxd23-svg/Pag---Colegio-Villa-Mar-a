@props(['items' => []])

<nav aria-label="Migas de pan" class="py-3 px-4 sm:px-6 lg:px-8 bg-white border-b border-slate-200/80 shadow-2xs">
    <div class="max-w-7xl mx-auto flex items-center gap-2 text-xs font-medium text-slate-500 overflow-x-auto whitespace-nowrap">
        <a href="{{ route('home') }}" class="flex items-center gap-1.5 text-vm-red font-bold hover:text-vm-red-dark transition-colors">
            <svg class="w-3.5 h-3.5 text-vm-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span>Inicio</span>
        </a>

        @foreach($items as $label => $url)
            <svg class="w-3 h-3 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            @if($loop->last || empty($url))
                <span class="text-slate-900 font-bold truncate max-w-xs">{{ $label }}</span>
            @else
                <a href="{{ $url }}" class="text-slate-600 hover:text-vm-red transition-colors truncate max-w-xs">{{ $label }}</a>
            @endif
        @endforeach
    </div>
</nav>