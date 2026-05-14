<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParkingLot extends Model
{
    protected $fillable = ['name', 'address', 'latitude', 'longitude', 'price_per_hour', 'total_slots'];

    public function parkingSlots()
    {
        return $this->hasMany(ParkingSlot::class);
    }
}
