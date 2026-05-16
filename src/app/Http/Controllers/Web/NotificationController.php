<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $notifications = $request->user()->notifications()->latest()->paginate(20);
        $request->user()->unreadNotifications->markAsRead();
        return view('notifications.index', compact('notifications'));
    }

    public function dropdown(Request $request): JsonResponse
    {
        $user = $request->user();
        $unread = $user->unreadNotifications()->take(10)->get()->map(fn ($n) => [
            'id'       => $n->id,
            'title'    => $n->data['message'] ?? 'Notifikasi',
            'url'      => $n->data['url'] ?? '#',
            'type'     => $n->data['type'] ?? 'general',
            'time_ago' => $n->created_at->diffForHumans(),
        ]);
        return response()->json([
            'unread_count' => $user->unreadNotifications()->count(),
            'items'        => $unread,
        ]);
    }

    public function markRead(Request $request, string $id): RedirectResponse|JsonResponse
    {
        $notification = $request->user()->notifications()->find($id);
        $notification?->markAsRead();

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }
        $url = $notification?->data['url'] ?? route('notifications.index');
        return redirect($url);
    }

    public function markAllRead(Request $request): RedirectResponse|JsonResponse
    {
        $request->user()->unreadNotifications->markAsRead();
        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }
        return back()->with('success', 'Semua notifikasi ditandai dibaca.');
    }
}
