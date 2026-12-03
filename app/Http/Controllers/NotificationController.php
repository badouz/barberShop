<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function open(string $notification): RedirectResponse
    {
        $userNotification = Auth::user()->notifications()->whereKey($notification)->firstOrFail();
        $userNotification->markAsRead();

        $reservationUuid = $userNotification->data['reservation_uuid'] ?? null;

        return $reservationUuid
            ? redirect()->route('admin.reservations.index', ['reservation' => $reservationUuid])
            : redirect()->route('admin.reservations.index');
    }

    public function readAll(): RedirectResponse
    {
        Auth::user()->unreadNotifications()->update(['read_at' => now()]);

        return back()->with('success', app()->getLocale() === 'fr'
            ? 'Toutes les notifications sont marquées comme lues.'
            : 'All notifications were marked as read.');
    }
}
