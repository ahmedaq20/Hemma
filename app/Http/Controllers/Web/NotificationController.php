<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $notifications = $request->user()
            ->notifications()
            ->latest()
            ->paginate(20)
            ->through(fn ($notification) => $this->serializeNotification($notification));

        return view('notifications.index', [
            'pageTitle' => 'الإشعارات',
            'notifications' => $notifications,
            'unreadCount' => $request->user()->unreadNotifications()->count(),
        ]);
    }

    public function summary(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'count' => $user->unreadNotifications()->count(),
            'latest' => $user->notifications()
                ->latest()
                ->limit(8)
                ->get()
                ->map(fn ($notification) => $this->serializeNotification($notification))
                ->values(),
        ]);
    }

    public function markAsRead(Request $request): JsonResponse|RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        if (! $request->expectsJson()) {
            return back()->with('status', 'تم تحديد كل الإشعارات كمقروءة.');
        }

        return response()->json(['count' => 0]);
    }

    private function serializeNotification($notification): array
    {
        $data = $notification->data ?? [];

        return [
            'id' => $notification->id,
            'type' => $data['type'] ?? 'system',
            'title' => $data['title'] ?? 'تنبيه',
            'body' => $data['body'] ?? '',
            'sender' => $data['sender'] ?? null,
            'url' => $data['url'] ?? '#',
            'icon' => $data['icon'] ?? 'ti-bell',
            'read_at' => optional($notification->read_at)->toDateTimeString(),
            'created_at' => optional($notification->created_at)->diffForHumans(),
        ];
    }
}
