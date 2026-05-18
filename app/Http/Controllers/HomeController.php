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
                'acceptedPayments' => $lot->vendor->accepted_payments ?? 'cash',
                'vendorUpi'     => $lot->vendor->upi_id ?? '9540025777@pthdfc',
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
        $parkingLots = ParkingLot::with('parkingSlots')->get()->map(function ($lot) {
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
