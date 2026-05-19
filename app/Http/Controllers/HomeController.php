<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ParkingLot;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    /**
     * Live Map Page
     * Fetches all parking lots from the database along with their
     * available slot count (computed dynamically from parking_slots table).
     */
    public function liveMap()
    {
        $parkingLots = ParkingLot::with(['parkingSlots', 'vendor'])->get()->map(function ($lot) {
            return [
                'id'            => $lot->id,
                'name'          => $lot->name,
                'address'       => $lot->address,
                'city'          => $lot->city,
                'area'          => $lot->area,
                'lat'           => (float) $lot->latitude,
                'lng'           => (float) $lot->longitude,
                'available'     => $lot->available_slots,
                'total'         => $lot->total_slots,
                'price'         => (float) $lot->price_per_hour,
                'isCovered'     => (bool) $lot->is_covered,
                'hasEvCharging' => (bool) $lot->has_ev_charging,
                'type'          => $lot->type,
                'operatingHours'=> $lot->operating_hours,
                'status'        => $lot->status,
                'cashEnabled'   => (bool) ($lot->cash_enabled ?? true),
                'upiEnabled'    => (bool) ($lot->upi_enabled ?? false),
                'receiverName'  => $lot->receiver_name ?? $lot->name,
                'upiId'         => $lot->upi_id ?? '',
                'qrCodeUrl'     => $lot->qr_code_url ?? '',
                'carsEnabled'   => (bool) ($lot->cars_enabled ?? true),
                'bikesEnabled'  => (bool) ($lot->bikes_enabled ?? false),
                'availableCars' => (int) ($lot->available_car_slots ?? 0),
                'totalCars'     => (int) ($lot->total_car_slots ?? 0),
                'availableBikes'=> (int) ($lot->available_bike_slots ?? 0),
                'totalBikes'    => (int) ($lot->total_bike_slots ?? 0),
            ];
        });

        return view('live-map', compact('parkingLots'));
    }

    /**
     * API endpoint for live polling.
     * The frontend calls this every few seconds to get updated slot counts
     * without reloading the page. Returns JSON.
     */
    public function liveMapData()
    {
        // Auto-cancel bookings that were not checked-in within 5 minutes of their start time
        $expiredBookings = \App\Models\Booking::with('parkingSlot.parkingLot')
            ->where('status', 'Pending Check-In')
            ->where('start_time', '<=', now()->subMinutes(5))
            ->get();
            
        foreach($expiredBookings as $b) {
            $b->update(['status' => 'Cancelled']);
            if ($b->parkingSlot) {
                $b->parkingSlot->update(['status' => 'Available']);
                // restore slots
                $lot = $b->parkingSlot->parkingLot;
                if ($lot) {
                    $vehicle = \App\Models\Vehicle::where('plate_number', $b->vehicle_plate)->first();
                    if ($vehicle && in_array($vehicle->vehicle_type, ['Bike'])) {
                        $lot->increment('available_bike_slots');
                    } else {
                        $lot->increment('available_car_slots');
                    }
                }
            }
        }

        $parkingLots = ParkingLot::with(['parkingSlots', 'vendor'])->get()->map(function ($lot) {
            return [
                'id'            => $lot->id,
                'name'          => $lot->name,
                'address'       => $lot->address,
                'city'          => $lot->city,
                'area'          => $lot->area,
                'lat'           => (float) $lot->latitude,
                'lng'           => (float) $lot->longitude,
                'available'     => $lot->available_slots,
                'total'         => $lot->total_slots,
                'price'         => (float) $lot->price_per_hour,
                'isCovered'     => (bool) $lot->is_covered,
                'hasEvCharging' => (bool) $lot->has_ev_charging,
                'type'          => $lot->type,
                'operatingHours'=> $lot->operating_hours,
                'status'        => $lot->status,
                'cashEnabled'   => (bool) ($lot->cash_enabled ?? true),
                'upiEnabled'    => false, // Disabled globally
                'receiverName'  => $lot->receiver_name ?? $lot->name,
                'upiId'         => $lot->upi_id ?? '',
                'qrCodeUrl'     => $lot->qr_code_url ?? '',
                'carsEnabled'   => (bool) ($lot->cars_enabled ?? true),
                'bikesEnabled'  => (bool) ($lot->bikes_enabled ?? false),
                'availableCars' => (int) ($lot->available_car_slots ?? 0),
                'totalCars'     => (int) ($lot->total_car_slots ?? 0),
                'availableBikes'=> (int) ($lot->available_bike_slots ?? 0),
                'totalBikes'    => (int) ($lot->total_bike_slots ?? 0),
            ];
        });

        return response()->json($parkingLots);
    }

    public function liveParking($id)
    {
        $lot = ParkingLot::with('vendor')->findOrFail($id);
        return view('live-parking', compact('id', 'lot'));
    }

    public function pricing()
    {
        return view('pricing');
    }

    public function contact()
    {
        return view('contact');
    }

    public function features()
    {
        return view('features');
    }
}
