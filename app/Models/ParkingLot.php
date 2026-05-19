<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParkingLot extends Model
{
    protected $fillable = [
        'vendor_id',
        'name',
        'address',
        'city',
        'area',
        'latitude',
        'longitude',
        'total_slots',
        'price_per_hour',
        'has_ev_charging',
        'is_covered',
        'type',
        'operating_hours',
        'image_url',
        'status',
        'cash_enabled',
        'upi_enabled',
        'receiver_name',
        'upi_id',
        'qr_code_url',
        'cars_enabled',
        'bikes_enabled',
        'total_car_slots',
        'available_car_slots',
        'total_bike_slots',
        'available_bike_slots',
    ];

    /**
     * Get the vendor (user) who manages this parking lot.
     * Each parking lot is assigned to one MCD contractor / private vendor.
     */
    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    /**
     * Get all individual parking slots within this lot.
     * A lot with total_slots=100 will have 100 ParkingSlot rows.
     */
    public function parkingSlots()
    {
        return $this->hasMany(ParkingSlot::class);
    }

    /**
     * Get all active bookings for this parking lot (through its slots).
     */
    public function bookings()
    {
        return $this->hasManyThrough(Booking::class, ParkingSlot::class);
    }

    /**
     * Calculate currently available slots by counting slots with 'Available' status.
     * This is the live count that changes when vendors mark cars entering/leaving.
     */
    public function getAvailableSlotsAttribute()
    {
        return $this->parkingSlots->where('status', 'Available')->count();
    }

    /**
     * Calculate occupied slots count.
     */
    public function getOccupiedSlotsAttribute()
    {
        return $this->parkingSlots->where('status', 'Occupied')->count();
    }
}
