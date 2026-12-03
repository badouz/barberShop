<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Reservation extends Model
{
    protected $table = 'reservations';

    protected $fillable = [
        'uuid',
        'user_id',
        'dateReservation',
        'time',
        'price',
        'barbermans_id',
        'name',
        'phone',
        'whatsapp',
        'status',
    ];

    protected static function booted(): void
    {
        static::creating(function (Reservation $reservation) {
            if (empty($reservation->uuid)) {
                $reservation->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function barberMan(): BelongsTo
    {
        return $this->belongsTo(BarberMan::class, 'barbermans_id', 'id');
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'reservationsservices', 'reservation_id', 'service_id');
    }

    public function getBarberShopAttribute()
    {
        return $this->barberMan?->barberShop;
    }
}
