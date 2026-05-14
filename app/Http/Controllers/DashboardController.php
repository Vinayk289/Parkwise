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

        $activeBooking = Booking::with('parkingSlot.parkingLot')
            ->where('user_id', auth()->id())
            ->where('status', 'Active')
            ->latest()
            ->first();

        return view('user.dashboard', compact('activeBooking'));
    }
}
