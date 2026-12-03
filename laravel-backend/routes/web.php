<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\ApprovalQueueController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\PublicPortalController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Institutional Portal Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicPortalController::class, 'index'])->name('portal.index');
Route::get('/portal/publications', [PublicPortalController::class, 'listPublications'])->name('portal.publications');
Route::post('/portal/publications/{publication}/view', [PublicPortalController::class, 'recordView'])->name('portal.publications.view');
Route::post('/portal/feedback', [FeedbackController::class, 'store'])->name('portal.feedback.store');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Authenticated SIPMS Portal Routes (All Active Institutional Roles)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,personnel,contributor,student'])->group(function () {
    // Profile & Dashboard
    Route::get('/auth/me', [AuthController::class, 'me'])->name('auth.me');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/summary', [DashboardController::class, 'summary'])->name('dashboard.summary');

    // Digital Resources (View & Download for all roles)
    Route::get('/resources', [ResourceController::class, 'index'])->name('resources.index');
    Route::get('/resources/{resource}/download', [ResourceController::class, 'download'])->name('resources.download');
    Route::get('/resources/export/csv', [ResourceController::class, 'exportCsv'])->name('resources.export');

    // Reader Feedback & Student Inquiries
    Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback.index');
    Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');

    // Notifications Center
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.readAll');

    /*
    |----------------------------------------------------------------------
    | Contributor, Publication Personnel & Administrator Routes
    |----------------------------------------------------------------------
    */
    Route::middleware('role:admin,personnel,contributor')->group(function () {
        Route::get('/publications', [PublicationController::class, 'index'])->name('publications.index');
        Route::post('/publications', [PublicationController::class, 'store'])->name('publications.store');
        Route::get('/publications/export/csv', [PublicationController::class, 'exportCsv'])->name('publications.export');
        Route::get('/publications/{publication}', [PublicationController::class, 'show'])->name('publications.show');
        Route::match(['put', 'patch'], '/publications/{publication}', [PublicationController::class, 'update'])->name('publications.update');
        Route::post('/publications/{publication}/archive', [PublicationController::class, 'toggleArchive'])->name('publications.archive');
        Route::delete('/publications/{publication}', [PublicationController::class, 'destroy'])->name('publications.destroy');
    });

    /*
    |----------------------------------------------------------------------
    | Editorial Desk (Publication Personnel & Administrator)
    |----------------------------------------------------------------------
    */
    Route::middleware('role:admin,personnel')->group(function () {
        // Approval Queue
        Route::get('/approval-queue', [ApprovalQueueController::class, 'index'])->name('approvals.index');
        Route::post('/approval-queue/{publication}/approve', [ApprovalQueueController::class, 'approve'])->name('approvals.approve');
        Route::post('/approval-queue/{publication}/decide', [ApprovalQueueController::class, 'decide'])->name('approvals.decide');

        // Resource Management (Upload / Archive / Delete)
        Route::post('/resources', [ResourceController::class, 'store'])->name('resources.store');
        Route::post('/resources/{resource}/archive', [ResourceController::class, 'archive'])->name('resources.archive');
        Route::delete('/resources/{resource}', [ResourceController::class, 'destroy'])->name('resources.destroy');

        // Feedback Resolution & Export
        Route::post('/feedback/{feedback}/resolve', [FeedbackController::class, 'resolve'])->name('feedback.resolve');
        Route::get('/feedback/export/csv', [FeedbackController::class, 'exportCsv'])->name('feedback.export');

        // Engagement Analytics & Executive Reports
        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
        Route::get('/analytics/metrics', [AnalyticsController::class, 'metrics'])->name('analytics.metrics');
        Route::get('/analytics/export/csv', [AnalyticsController::class, 'exportCsv'])->name('analytics.export');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export/csv', [ReportController::class, 'exportCsv'])->name('reports.export');
    });

    /*
    |----------------------------------------------------------------------
    | Administrator Only Routes (User Governance & System Settings)
    |----------------------------------------------------------------------
    */
    Route::middleware('role:admin')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/export/csv', [UserController::class, 'exportCsv'])->name('users.export');
        Route::match(['put', 'patch'], '/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggleStatus');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
    });
});
