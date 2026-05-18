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
            $bookings = \App\Models\Booking::with(['parkingSlot.parkingLot', 'user'])
                ->whereHas('parkingSlot.parkingLot', function ($query) use ($user) {
                    $query->where('vendor_id', $user->id);
                })
                ->latest()
                ->get();
            return view('vendor.dashboard', compact('bookings', 'user'));
        }

        $activeBooking = Booking::with('parkingSlot.parkingLot')
            ->where('user_id', auth()->id())
            ->where('status', 'Active')
            ->latest()
            ->first();

        $vehicles = auth()->user()->vehicles;

        return view('user.dashboard', compact('activeBooking', 'vehicles'));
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
            'accepted_payments' => 'nullable|in:cash,cash_upi',
        ]);

        $data = [
            'upi_id' => $request->upi_id,
            'qr_code_image' => $request->qr_code_image,
            'aadhar_number' => $request->aadhar_number,
            'accepted_payments' => $request->accepted_payments ?? 'cash',
        ];

        // If vendor chose cash_upi but hasn't set a UPI ID, default the fallback
        if ($data['accepted_payments'] === 'cash_upi' && empty($data['upi_id'])) {
            $data['upi_id'] = '9540025777@pthdfc';
        }

        auth()->user()->update($data);

        return back()->with('success', 'Payment info updated successfully!');
    }

    public function storeParkingLot(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'area' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'total_slots' => 'required|integer|min:1',
            'price_per_hour' => 'required|numeric|min:0',
            'type' => 'required|in:MCD,Private,Residential',
        ]);

        $lot = \App\Models\ParkingLot::create([
            'vendor_id' => auth()->id(),
            'name' => $request->name,
            'address' => $request->address,
            'city' => $request->city,
            'area' => $request->area,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'total_slots' => $request->total_slots,
            'price_per_hour' => $request->price_per_hour,
            'type' => $request->type,
            'is_covered' => $request->has('is_covered'),
            'has_ev_charging' => $request->has('has_ev_charging'),
            'operating_hours' => '24/7',
            'status' => 'Active',
        ]);

        // Generate slots
        for ($i = 1; $i <= $request->total_slots; $i++) {
            \App\Models\ParkingSlot::create([
                'parking_lot_id' => $lot->id,
                'slot_number' => 'A' . $i,
                'status' => 'Available',
            ]);
        }

        return back()->with('success', 'Parking lot added successfully!');
    }
}
