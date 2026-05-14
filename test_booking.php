<?php
$lot = \App\Models\ParkingLot::firstOrCreate(
    ['name' => 'Connaught Place Smart Parking'],
    [
        'address' => 'Connaught Place, New Delhi',
        'latitude' => 28.6304,
        'longitude' => 77.2177,
        'price_per_hour' => 50,
        'total_slots' => 200
    ]
);

$slot = \App\Models\ParkingSlot::firstOrCreate(
    [
        'parking_lot_id' => $lot->id,
        'slot_number' => 'A1',
    ],
    [
        'status' => 'Available'
    ]
);

$slot->update(['status' => 'Occupied']);

$booking = \App\Models\Booking::create([
    'user_id' => 1,
    'parking_slot_id' => $slot->id,
    'start_time' => \Carbon\Carbon::now(),
    'end_time' => \Carbon\Carbon::now()->addHours(1),
    'total_amount' => 55,
    'status' => 'Active',
]);

echo "SUCCESS: " . $booking->id;
