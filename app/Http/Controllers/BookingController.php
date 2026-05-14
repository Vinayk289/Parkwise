<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\ParkingLot;
use App\Models\ParkingSlot;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'slot_id' => 'required|string',
            'amount' => 'required|numeric',
        ]);

        $lot = ParkingLot::firstOrCreate(
            ['name' => 'Connaught Place Smart Parking'],
            [
                'address' => 'Connaught Place, New Delhi',
                'latitude' => 28.6304,
                'longitude' => 77.2177,
                'price_per_hour' => 50,
                'total_slots' => 200
            ]
        );

        $slot = ParkingSlot::firstOrCreate(
            [
                'parking_lot_id' => $lot->id,
                'slot_number' => $request->slot_id,
            ],
            [
                'status' => 'Available'
            ]
        );

        $slot->update(['status' => 'Occupied']);

        Booking::create([
            'user_id' => auth()->id(),
            'parking_slot_id' => $slot->id,
            'start_time' => Carbon::now(),
            'end_time' => Carbon::now()->addHours(1),
            'total_amount' => $request->amount,
            'status' => 'Active',
        ]);

        return redirect()->route('dashboard')->with('success', 'Booking confirmed successfully!');
    }
}
