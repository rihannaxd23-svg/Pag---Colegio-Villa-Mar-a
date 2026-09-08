<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class ContactMessageController extends Controller
{
    public function index(Request $request)
    {
        $query = ContactMessage::query();

        if ($request->has('unread')) {
            $query->where('is_read', false);
        }

        $messages = $query->latest()->paginate(15)->withQueryString();
        $unreadCount = ContactMessage::where('is_read', false)->count();

        return view('admin.contact-messages.index', compact('messages', 'unreadCount'));
    }

    public function show(ContactMessage $contactMessage)
    {
        if (!$contactMessage->is_read) {
            $contactMessage->update(['is_read' => true]);
            Cache::forget('admin_unread_messages_count');
        }

        return view('admin.contact-messages.show', compact('contactMessage'));
    }

    public function toggleRead(ContactMessage $contactMessage)
    {
        $contactMessage->update(['is_read' => !$contactMessage->is_read]);
        Cache::forget('admin_unread_messages_count');

        return back()->with('success', 'Estado de lectura actualizado.');
    }

    public function destroy(Request $request, ContactMessage $contactMessage)
    {
        $sender = $contactMessage->name;
        $contactMessage->delete();
        Cache::forget('admin_unread_messages_count');

        ActivityLog::record('deleted', 'contact_messages', "Mensaje de {$sender} eliminado.");

        return redirect()->route('admin.contact-messages.index')
            ->with('success', 'Mensaje eliminado.');
    }
}