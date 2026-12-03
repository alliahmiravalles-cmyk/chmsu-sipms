<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $user = $request->user();
        $filter = $request->query('filter', 'all');

        $notifications = $user->notifications()->latest()->take(50)->get();

        $formatted = $notifications->map(function ($notif) {
            $data = $notif->data;

            return [
                'id' => $notif->id,
                'title' => $data['title'] ?? 'System Alert',
                'message' => $data['message'] ?? '',
                'category' => $data['category'] ?? 'System',
                'icon' => $data['icon'] ?? 'fa-circle-info',
                'type' => $data['type'] ?? 'info',
                'actionUrl' => $data['action_url'] ?? '/dashboard',
                'read' => $notif->read_at !== null,
                'timestamp' => $notif->created_at?->diffForHumans(),
            ];
        });

        if ($filter === 'unread') {
            $formatted = $formatted->where('read', false)->values();
        } elseif ($filter !== 'all') {
            $formatted = $formatted->where('category', $filter)->values();
        }

        $unreadCount = $user->unreadNotifications()->count();

        if ($request->expectsJson()) {
            return response()->json([
                'data' => $formatted->values(),
                'unreadCount' => $unreadCount,
            ]);
        }

        return view('notifications.index', [
            'notifications' => $formatted,
            'unreadCount' => $unreadCount,
        ]);
    }

    public function markRead(Request $request, string $id): JsonResponse|RedirectResponse
    {
        $notification = $request->user()->notifications()->where('id', $id)->firstOrFail();
        $notification->markAsRead();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Notification marked as read.',
                'unreadCount' => $request->user()->unreadNotifications()->count(),
            ]);
        }

        return back();
    }

    public function markAllRead(Request $request): JsonResponse|RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'All notifications marked as read.',
                'unreadCount' => 0,
            ]);
        }

        return back()->with('success', 'All notifications marked as read.');
    }
}
