<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Admission;
use App\Models\Campus;
use App\Models\ContactMessage;
use App\Models\Event;
use App\Models\News;
use App\Models\Teacher;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $metrics = [
            'pending_admissions' => Admission::where('status', 'pendiente')->count(),
            'total_admissions' => Admission::count(),
            'published_news' => News::where('is_active', true)->count(),
            'active_teachers' => Teacher::where('is_active', true)->count(),
            'active_campuses' => Campus::where('is_active', true)->count(),
            'unread_messages' => ContactMessage::where('is_read', false)->count(),
            'upcoming_events' => Event::where('event_date', '>=', now())->where('is_active', true)->count(),
        ];

        $recentAdmissions = Admission::latest()->take(5)->get();
        $recentMessages = ContactMessage::latest()->take(5)->get();
        $recentActivities = ActivityLog::with('user')->latest()->take(8)->get();

        return view('admin.dashboard', compact('metrics', 'recentAdmissions', 'recentMessages', 'recentActivities'));
    }
}