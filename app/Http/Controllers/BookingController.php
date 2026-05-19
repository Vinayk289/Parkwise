<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\ParkingLot;
use App\Models\ParkingSlot;
use App\Models\Vehicle;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        \Log::info('Booking attempt: ', $request->all());
        $request->validate([
            'parking_lot_id' => 'required|exists:parking_lots,id',
            'slot_id' => 'required|string',
            'amount' => 'required|numeric',
            'time_slot' => 'required|string',
            'payment_method' => 'required|in:cash,upi',
            'vehicle_plate' => 'required|string|max:20',
            'utr_number' => 'nullable|string|max:50',
        ]);

        // Must be a registered vehicle (no guest)
        $plate = strtoupper(trim($request->vehicle_plate));
        $vehicle = Vehicle::where('user_id', auth()->id())
            ->where('plate_number', $plate)
            ->first();

        if (!$vehicle) {
            return back()->withErrors(['vehicle_plate' => 'Please select a registered vehicle before booking.'])->withInput();
        }

        $lot = ParkingLot::findOrFail($request->parking_lot_id);

        // Determine vehicle category: Car or Bike
        $isBike = in_array($vehicle->vehicle_type, ['Bike']);
        $isCar = in_array($vehicle->vehicle_type, ['Car', 'SUV', 'Auto']);

        // Check slot availability by vehicle type
        if ($isCar) {
            if (!$lot->cars_enabled || $lot->available_car_slots <= 0) {
                return back()->withErrors(['vehicle_plate' => 'No car slots available at this parking.'])->withInput();
            }
            $lot->decrement('available_car_slots');
        } elseif ($isBike) {
            if (!$lot->bikes_enabled || $lot->available_bike_slots <= 0) {
                return back()->withErrors(['vehicle_plate' => 'No bike slots available at this parking.'])->withInput();
            }
            $lot->decrement('available_bike_slots');
        }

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

        if ($request->time_slot === 'Immediate') {
            $startTime = now();
            $endTime = now()->addHours(1);
        } else {
            $timeParts = explode(' - ', $request->time_slot);
            $startTime = Carbon::parse($timeParts[0] ?? now());
            $endTime = Carbon::parse($timeParts[1] ?? now()->addHours(1));

            if ($startTime->isPast()) {
                $startTime->addDay();
                $endTime->addDay();
            }
        }

        $status = 'Pending Check-In';

        Booking::create([
            'user_id' => auth()->id(),
            'parking_slot_id' => $slot->id,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'total_amount' => $request->amount,
            'status' => $status,
            'payment_method' => 'cash',
            'vehicle_plate' => $plate,
        ]);

        $msg = 'Your slot number is ' . $slot->slot_number . '.';

        return redirect()->route('live-map')->with('success', $msg);
    }

    public function checkIn($id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'Pending Check-In')
            ->firstOrFail();

        $startTime = \Carbon\Carbon::parse($booking->start_time);
        
        if (now()->lt($startTime)) {
            return back()->with('error', 'You can only check in at or after your scheduled start time (' . $startTime->format('h:i A') . '). Please wait.');
        }

        $booking->update([
            'status' => 'Active',
            'start_time' => now()
        ]);

        return back()->with('success', 'Checked in successfully!');
    }

    public function cancel($id)
    {
        $booking = Booking::with('parkingSlot.parkingLot')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'Pending Check-In')
            ->firstOrFail();

        $booking->update(['status' => 'Cancelled']);
        $booking->parkingSlot->update(['status' => 'Available']);

        // Restore the slot based on vehicle type
        $lot = $booking->parkingSlot->parkingLot;
        $vehicle = Vehicle::where('plate_number', $booking->vehicle_plate)->first();
        
        if ($vehicle) {
            $isBike = in_array($vehicle->vehicle_type, ['Bike']);
            if ($isBike) {
                $lot->increment('available_bike_slots');
            } else {
                $lot->increment('available_car_slots');
            }
        } else {
            $lot->increment('available_car_slots');
        }
        $lot->increment('available_slots');

        return back()->with('success', 'Booking cancelled successfully.');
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
        $booking = Booking::with('parkingSlot.parkingLot')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'Active')
            ->firstOrFail();

        $booking->update(['status' => 'Completed']);
        $booking->parkingSlot->update(['status' => 'Available']);

        // Restore the slot based on vehicle type
        $lot = $booking->parkingSlot->parkingLot;
        $vehicle = Vehicle::where('plate_number', $booking->vehicle_plate)->first();
        
        if ($vehicle) {
            $isBike = in_array($vehicle->vehicle_type, ['Bike']);
            if ($isBike) {
                $lot->increment('available_bike_slots');
                // Don't exceed total
                if ($lot->available_bike_slots > $lot->total_bike_slots) {
                    $lot->update(['available_bike_slots' => $lot->total_bike_slots]);
                }
            } else {
                $lot->increment('available_car_slots');
                if ($lot->available_car_slots > $lot->total_car_slots) {
                    $lot->update(['available_car_slots' => $lot->total_car_slots]);
                }
            }
        } else {
            // Fallback: restore car slot
            $lot->increment('available_car_slots');
            if ($lot->available_car_slots > $lot->total_car_slots) {
                $lot->update(['available_car_slots' => $lot->total_car_slots]);
            }
        }
        $lot->increment('available_slots');

        return redirect()->route('dashboard')->with('success', 'Checked out successfully! Thank you for using Parkwise.');
    }
}
