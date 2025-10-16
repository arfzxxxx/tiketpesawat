<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'flight_id',
        'passenger_name',
        'passenger_email',
        'passenger_phone',
        'whatsapp_number',
        'seat_number',
        'payment_status',
        'checkin_status',
        'checkin_at',
        'booking_code',
    ];

    protected $dates = [
        'checkin_at',
        'created_at',
        'updated_at',
    ];

    public function flight()
    {
        return $this->belongsTo(Flight::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
