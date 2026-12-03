<?php

namespace App\Providers;

use App\Models\Feedback;
use App\Models\Publication;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(['layouts.*', 'partials.*'], function ($view) {
            $user = Auth::user();

            $navCounts = [
                'publications' => 0,
                'pendingApprovals' => 0,
                'pendingFeedback' => 0,
                'unreadNotifications' => 0,
                'recentNotifications' => collect(),
            ];

            if ($user && Schema::hasTable('publications')) {
                $navCounts['publications'] = $user->role === 'contributor'
                    ? Publication::where('author_id', $user->id)->count()
                    : Publication::count();
                $navCounts['pendingApprovals'] = Publication::pending()->count();
            }

            if ($user && Schema::hasTable('feedback')) {
                $navCounts['pendingFeedback'] = Feedback::where('status', 'Pending Review')->count();
            }

            if ($user && Schema::hasTable('notifications')) {
                $navCounts['unreadNotifications'] = $user->unreadNotifications()->count();
                $navCounts['recentNotifications'] = $user->unreadNotifications()->latest()->take(5)->get();
            }

            $portalSettings = Schema::hasTable('system_settings')
                ? SystemSetting::allAsMap()
                : [];

            $view->with([
                'currentUser' => $user,
                'navCounts' => $navCounts,
                'portalSettings' => $portalSettings,
            ]);
        });
    }
}
