<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = ['booking_id', 'reservation_code', 'notes'];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
