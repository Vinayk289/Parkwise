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
            'parking_lot_id' => 'required|exists:parking_lots,id',
            'slot_id' => 'required|string',
            'amount' => 'required|numeric',
            'time_slot' => 'required|string',
            'payment_method' => 'required|in:cash,upi',
            'vehicle_plate' => 'nullable|string|max:20',
        ]);

        $lot = ParkingLot::findOrFail($request->parking_lot_id);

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

        $timeParts = explode(' - ', $request->time_slot);
        $startTime = Carbon::parse($timeParts[0] ?? now());
        $endTime = Carbon::parse($timeParts[1] ?? now()->addHours(1));

        Booking::create([
            'user_id' => auth()->id(),
            'parking_slot_id' => $slot->id,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'total_amount' => $request->amount,
            'status' => 'Active',
            'payment_method' => $request->payment_method,
            'vehicle_plate' => $this->resolveVehiclePlate($request),
        ]);

        return redirect()->route('dashboard')->with('success', 'Booking confirmed successfully!');
    }

    public function extend(Request $request, $id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'Active')
            ->firstOrFail();

        $hours = (int) $request->input('hours', 1);
        $pricePerHour = $booking->parkingSlot->parkingLot->price_per_hour ?? 40;
        $extraAmount = $pricePerHour * $hours;

        $booking->update([
            'end_time' => Carbon::parse($booking->end_time)->addHours($hours),
            'total_amount' => $booking->total_amount + $extraAmount,
        ]);

        return redirect()->route('dashboard')->with('success', "Booking extended by {$hours} hour(s). ₹{$extraAmount} added.");
    }

    public function checkout($id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'Active')
            ->firstOrFail();

        $booking->update(['status' => 'Completed']);
        $booking->parkingSlot->update(['status' => 'Available']);

        return redirect()->route('dashboard')->with('success', 'Checked out successfully! Thank you for using Parkwise.');
    }

    private function resolveVehiclePlate($request)
    {
        $plate = $request->vehicle_plate;

        if (!$plate || $plate === 'guest') {
            return 'Guest Vehicle';
        }

        if ($plate === '__manual__') {
            $manual = $request->vehicle_plate_manual;
            return $manual ? strtoupper(trim($manual)) : 'Guest Vehicle';
        }

        return strtoupper($plate);
    }
}
