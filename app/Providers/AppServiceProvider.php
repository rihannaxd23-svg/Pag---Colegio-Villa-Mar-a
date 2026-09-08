<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\SiteSetting;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $allSettings = SiteSetting::getAllCached();
            $view->with([
                'siteSettings'   => $allSettings,
                'whatsappNumber' => $allSettings['school_phone_secondary'] ?? '51999888777',
            ]);
        });

        View::composer(['layouts.admin', 'admin.*'], function ($view) {
            $pendingCount = \Illuminate\Support\Facades\Cache::remember('admin_pending_count', 3600, function () {
                return \App\Models\Admission::where('status', 'pendiente')->count();
            });
            $unreadMsg = \Illuminate\Support\Facades\Cache::remember('admin_unread_messages_count', 3600, function () {
                return \App\Models\ContactMessage::where('is_read', false)->count();
            });

            $view->with([
                'pendingCount' => $pendingCount,
                'pendingAdm'   => $pendingCount,
                'unreadMsg'    => $unreadMsg,
            ]);
        });
    }
}
