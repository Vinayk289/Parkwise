<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'admin') {
            return view('admin.dashboard');
        }

        if (auth()->user()->role === 'vendor') {
            $user = auth()->user();
            $parkingLots = \App\Models\ParkingLot::where('vendor_id', $user->id)->get();
            $query = \App\Models\Booking::with(['parkingSlot.parkingLot', 'user'])
                ->whereHas('parkingSlot.parkingLot', function ($q) use ($user) {
                    $q->where('vendor_id', $user->id);
                });
            
            if (request()->has('lot_id')) {
                $query->whereHas('parkingSlot', function ($q) {
                    $q->where('parking_lot_id', request('lot_id'));
                });
            }

            $bookings = $query->latest()->get();
            return view('vendor.dashboard', compact('bookings', 'user', 'parkingLots'));
        }

        $activeBooking = Booking::with('parkingSlot.parkingLot')
            ->where('user_id', auth()->id())
            ->whereIn('status', ['Active', 'Pending Check-In'])
            ->latest()
            ->first();

        $vehicles = auth()->user()->vehicles;

        $pastBookings = Booking::with('parkingSlot.parkingLot')
            ->where('user_id', auth()->id())
            ->where('status', 'Completed')
            ->latest()
            ->take(10)
            ->get();

        return view('user.dashboard', compact('activeBooking', 'vehicles', 'pastBookings'));
    }

    public function storeVehicle(Request $request)
    {
        $request->validate([
            'plate_number' => 'required|string|max:20',
            'vehicle_type' => 'required|in:Car,Bike,SUV,Auto',
            'nickname' => 'nullable|string|max:50',
        ]);

        auth()->user()->vehicles()->create([
            'plate_number' => strtoupper($request->plate_number),
            'vehicle_type' => $request->vehicle_type,
            'nickname' => $request->nickname,
        ]);

        return back()->with('success', 'Vehicle added successfully!');
    }

    public function deleteVehicle($id)
    {
        $vehicle = \App\Models\Vehicle::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $vehicle->delete();

        return back()->with('success', 'Vehicle removed.');
    }

    public function updatePaymentInfo(Request $request)
    {
        $request->validate([
            'upi_id' => 'nullable|string|max:255',
            'qr_code_image' => 'nullable|string|max:1000',
            'aadhar_number' => 'nullable|string|max:12',
            'accepted_payments' => 'nullable|in:cash,cash_upi,all',
        ]);

        $data = [
            'upi_id' => $request->upi_id,
            'qr_code_image' => $request->qr_code_image,
            'aadhar_number' => $request->aadhar_number,
            'accepted_payments' => $request->accepted_payments ?? 'cash',
        ];

        // If vendor chose cash_upi or all but hasn't set a UPI ID, default the fallback
        if (in_array($data['accepted_payments'], ['cash_upi', 'all']) && empty($data['upi_id'])) {
            $data['upi_id'] = '9540025777@pthdfc';
        }

        auth()->user()->update($data);

        return back()->with('success', 'Payment info updated successfully!');
    }

    public function storeParkingLot(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'area' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'price_per_hour' => 'required|numeric|min:0',
            'type' => 'required|in:MCD,Private,Residential',
            'receiver_name' => 'nullable|string|max:255',
            'upi_id' => 'nullable|string|max:255',
        ];

        // Vehicle type slot validation
        if ($request->has('cars_enabled')) {
            $rules['total_car_slots'] = 'required|integer|min:1';
        }
        if ($request->has('bikes_enabled')) {
            $rules['total_bike_slots'] = 'required|integer|min:1';
        }

        $request->validate($rules);

        // Must have at least one vehicle type
        if (!$request->has('cars_enabled') && !$request->has('bikes_enabled')) {
            return back()->withErrors(['vehicle_type' => 'You must enable at least one vehicle type (Cars or Bikes).'])->withInput();
        }

        $totalCarSlots = $request->has('cars_enabled') ? (int) $request->total_car_slots : 0;
        $totalBikeSlots = $request->has('bikes_enabled') ? (int) $request->total_bike_slots : 0;
        $totalSlots = $totalCarSlots + $totalBikeSlots;

        $qrCodeUrl = null;
        if ($request->hasFile('qr_code')) {
            $path = $request->file('qr_code')->store('qr_codes', 'public');
            $qrCodeUrl = '/storage/' . $path;
        }

        $lot = \App\Models\ParkingLot::create([
            'vendor_id' => auth()->id(),
            'name' => $request->name,
            'address' => $request->address,
            'city' => $request->city,
            'area' => $request->area,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'total_slots' => $totalSlots,
            'price_per_hour' => $request->price_per_hour,
            'type' => $request->type,
            'is_covered' => $request->has('is_covered'),
            'has_ev_charging' => $request->has('has_ev_charging'),
            'operating_hours' => '24/7',
            'status' => 'Active',
            'cars_enabled' => $request->has('cars_enabled'),
            'bikes_enabled' => $request->has('bikes_enabled'),
            'total_car_slots' => $totalCarSlots,
            'available_car_slots' => $totalCarSlots,
            'total_bike_slots' => $totalBikeSlots,
            'available_bike_slots' => $totalBikeSlots,
        ]);

        // Generate slot records
        for ($i = 1; $i <= $totalSlots; $i++) {
            \App\Models\ParkingSlot::create([
                'parking_lot_id' => $lot->id,
                'slot_number' => 'A' . $i,
                'status' => 'Available',
            ]);
        }

        return back()->with('success', 'Parking lot added successfully!');
    }

    public function approveBooking($id)
    {
        $booking = \App\Models\Booking::with('parkingSlot.parkingLot')->findOrFail($id);
        
        // Verify vendor owns this lot
        if ($booking->parkingSlot->parkingLot->vendor_id !== auth()->id()) {
            abort(403);
        }

        $booking->update(['status' => 'Active']);

        return back()->with('success', 'Booking #' . $id . ' approved!');
    }

    public function rejectBooking($id)
    {
        $booking = \App\Models\Booking::with('parkingSlot.parkingLot')->findOrFail($id);
        
        if ($booking->parkingSlot->parkingLot->vendor_id !== auth()->id()) {
            abort(403);
        }

        $booking->update(['status' => 'Rejected']);
        $booking->parkingSlot->update(['status' => 'Available']);

        return back()->with('success', 'Booking #' . $id . ' rejected.');
    }

    public function vendorCheckIn($id)
    {
        $booking = \App\Models\Booking::with('parkingSlot.parkingLot')->findOrFail($id);
        
        if ($booking->parkingSlot->parkingLot->vendor_id !== auth()->id()) {
            abort(403);
        }

        $booking->update([
            'status' => 'Active',
            'start_time' => now()
        ]);

        return back()->with('success', 'Manually checked in booking #' . $id);
    }

    public function vendorCheckout($id)
    {
        $booking = \App\Models\Booking::with('parkingSlot.parkingLot')->findOrFail($id);
        
        if ($booking->parkingSlot->parkingLot->vendor_id !== auth()->id()) {
            abort(403);
        }

        $booking->update(['status' => 'Completed']);
        $booking->parkingSlot->update(['status' => 'Available']);

        $lot = $booking->parkingSlot->parkingLot;
        $vehicle = \App\Models\Vehicle::where('plate_number', $booking->vehicle_plate)->first();
        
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

        return back()->with('success', 'Manually checked out booking #' . $id);
    }
}
