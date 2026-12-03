<?php

namespace App\Notifications;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReservationCreatedNotification extends Notification
{
    use Queueable;

    public function __construct(
        private Reservation $reservation,
        private string $shopName
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'reservation_uuid' => $this->reservation->uuid,
            'reservation_name' => $this->reservation->name,
            'shop_name' => $this->shopName,
            'date' => $this->reservation->dateReservation,
            'time' => $this->reservation->time,
        ];
    }
}
