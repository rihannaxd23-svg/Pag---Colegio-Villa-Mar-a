@extends('layouts.admin')

@section('title', 'Mensajes de Contacto')
@section('header', 'Bandeja de Mensajes de Contacto')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div class="flex items-center gap-3">
            @if ($unreadCount > 0)
                <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-bold border border-amber-200 shadow-2xs">
                    {{ $unreadCount }} sin leer
                </span>
            @endif
            <a href="{{ route('admin.contact-messages.index', ['unread' => 1]) }}" class="text-xs font-bold {{ request('unread') ? 'text-vm-red' : 'text-slate-500 hover:text-slate-800' }} transition-colors">Solo no leídos</a>
            <span class="text-slate-300">•</span>
            <a href="{{ route('admin.contact-messages.index') }}" class="text-xs font-bold {{ !request('unread') ? 'text-vm-red' : 'text-slate-500 hover:text-slate-800' }} transition-colors">Todos</a>
        </div>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-slate-100 bg-slate-50/80">
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-slate-500 uppercase tracking-wider w-8"></th>
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-slate-500 uppercase tracking-wider">Remitente</th>
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-slate-500 uppercase tracking-wider hidden md:table-cell">Asunto / Mensaje</th>
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-slate-500 uppercase tracking-wider">Fecha</th>
                    <th class="text-right px-5 py-3.5 text-xs font-bold text-slate-500 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($messages as $msg)
                    <tr class="hover:bg-slate-50/80 transition-colors {{ !$msg->is_read ? 'bg-blue-50/30 border-l-4 border-l-vm-blue' : '' }}">
                        <td class="px-5 py-4 text-center">
                            @if (!$msg->is_read)
                                <span class="w-2.5 h-2.5 rounded-full bg-vm-red inline-block shadow-xs"></span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-{{ !$msg->is_read ? 'black' : 'bold' }} text-slate-900 text-sm">{{ $msg->name }}</p>
                            <p class="text-xs text-slate-500">{{ $msg->email }}</p>
                        </td>
                        <td class="px-5 py-4 hidden md:table-cell text-xs text-slate-600 max-w-xs truncate">
                            {{ $msg->subject ?? Str::limit($msg->message, 80) }}
                        </td>
                        <td class="px-5 py-4 text-xs text-slate-400 font-mono">{{ $msg->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.contact-messages.show', $msg) }}" class="py-1.5 px-3.5 rounded-lg bg-slate-100 hover:bg-vm-red hover:text-white text-slate-700 border border-slate-200 text-xs font-bold transition-colors">Ver</a>
                                <form method="POST" action="{{ route('admin.contact-messages.destroy', $msg) }}" onsubmit="return confirm('¿Eliminar este mensaje?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-vm-red hover:bg-slate-50 transition-colors cursor-pointer" title="Eliminar mensaje">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-12 text-slate-400 text-sm">No hay mensajes en la bandeja.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>

    <div>{{ $messages->links() }}</div>
</div>
@endsection