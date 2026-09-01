@extends('layouts.admin')

@section('title', 'Mensaje de Contacto')
@section('header', 'Mensaje de: ' . $contactMessage->name)

@section('content')
<div class="max-w-2xl space-y-6">
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs">
        <!-- Cabecera -->
        <div class="flex items-start justify-between border-b border-slate-100 pb-5">
            <div>
                <h3 class="text-xl font-black text-slate-900">{{ $contactMessage->name }}</h3>
                <div class="flex items-center flex-wrap gap-3 mt-1.5 text-xs text-slate-500 font-medium">
                    <a href="mailto:{{ $contactMessage->email }}" class="text-vm-red hover:underline">{{ $contactMessage->email }}</a>
                    @if ($contactMessage->phone)
                        <span>•</span>
                        <a href="tel:{{ $contactMessage->phone }}" class="hover:text-slate-900">{{ $contactMessage->phone }}</a>
                    @endif
                    <span>•</span>
                    <span class="font-mono text-slate-400">{{ $contactMessage->created_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold border shadow-2xs {{ $contactMessage->is_read ? 'bg-slate-100 text-slate-600 border-slate-200' : 'bg-blue-50 text-vm-red border-blue-200' }}">
                {{ $contactMessage->is_read ? 'Leído' : 'No leído' }}
            </span>
        </div>

        @if ($contactMessage->subject)
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Asunto</p>
                <p class="text-slate-900 font-bold">{{ $contactMessage->subject }}</p>
            </div>
        @endif

        <div>
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Mensaje</p>
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-5 text-slate-700 text-sm leading-relaxed whitespace-pre-wrap">{{ $contactMessage->message }}</div>
        </div>

        <!-- Acciones -->
        <div class="flex items-center justify-between pt-4 border-t border-slate-100">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.contact-messages.index') }}" class="text-xs font-bold text-slate-500 hover:text-vm-red transition-colors">← Volver</a>
                <span class="text-slate-300">•</span>
                <form method="POST" action="{{ route('admin.contact-messages.toggle-read', $contactMessage) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="text-xs font-bold text-slate-500 hover:text-slate-800 transition-colors cursor-pointer">
                        {{ $contactMessage->is_read ? 'Marcar como no leído' : 'Marcar como leído' }}
                    </button>
                </form>
            </div>
            <div class="flex items-center gap-3">
                <a href="mailto:{{ $contactMessage->email }}?subject=Re: {{ $contactMessage->subject }}" class="py-2.5 px-5 rounded-xl bg-vm-red hover:bg-vm-red-dark text-white text-xs font-bold shadow-xs transition-colors cursor-pointer">
                    Responder por Email
                </a>
                <form method="POST" action="{{ route('admin.contact-messages.destroy', $contactMessage) }}" onsubmit="return confirm('¿Eliminar este mensaje definitivamente?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-slate-50 text-slate-600 hover:text-vm-red border border-slate-200 text-xs font-bold transition-colors cursor-pointer">
                        Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection