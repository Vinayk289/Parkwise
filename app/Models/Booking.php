<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['user_id', 'parking_slot_id', 'start_time', 'end_time', 'total_amount', 'status', 'payment_method', 'vehicle_plate', 'utr_number'];

    public function parkingSlot()
    {
        return $this->belongsTo(ParkingSlot::class);
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
