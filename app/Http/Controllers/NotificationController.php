<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Mark a specific notification as read and redirect to its destination.
     */
    public function markAsRead(Request $request, string $id): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $notification = $user->notifications()->where('id', $id)->first();

        if ($notification !== null) {
            $notification->markAsRead();
            $targetUrl = $notification->data['url'] ?? route('wishlist.index', ['view' => 'partner']);

            return redirect($targetUrl);
        }

        return back();
    }

    /**
     * Mark all unread notifications as read.
     */
    public function markAllAsRead(): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $user->unreadNotifications->markAsRead();

        return back()->with('info', 'Todas las notificaciones han sido marcadas como leídas.');
    }
}
