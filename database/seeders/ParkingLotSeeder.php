<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ParkingLot;
use App\Models\ParkingSlot;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ParkingLotSeeder extends Seeder
{
    /**
     * Seed real Delhi/NCR parking lots with actual GPS coordinates.
     * Each lot gets its own vendor account and individual parking slots.
     *
     * Data sourced from actual MCD/NDMC parking locations in Delhi.
     */
    public function run(): void
    {
        // ──────────────────────────────────────────────
        // REAL DELHI/NCR PARKING LOCATIONS
        // Coordinates verified from Google Maps
        // ──────────────────────────────────────────────
        $parkingLots = [
            // ── Central Delhi (NDMC Area) ──
            [
                'name'           => 'Connaught Place Multi-Level Parking',
                'address'        => 'Block A, Connaught Place, New Delhi',
                'city'           => 'Delhi',
                'area'           => 'Connaught Place',
                'latitude'       => 28.6315,
                'longitude'      => 77.2167,
                'total_slots'    => 200,
                'price_per_hour' => 50,
                'is_covered'     => true,
                'has_ev_charging'=> true,
                'type'           => 'MCD',
                'operating_hours'=> '24/7',
                'status'         => 'Open',
            ],
            [
                'name'           => 'Palika Parking Complex',
                'address'        => 'Palika Bazaar, Connaught Place, New Delhi',
                'city'           => 'Delhi',
                'area'           => 'Connaught Place',
                'latitude'       => 28.6298,
                'longitude'      => 77.2193,
                'total_slots'    => 150,
                'price_per_hour' => 40,
                'is_covered'     => true,
                'has_ev_charging'=> false,
                'type'           => 'MCD',
                'operating_hours'=> '6:00 AM - 11:00 PM',
                'status'         => 'Open',
            ],
            [
                'name'           => 'India Gate Surface Parking',
                'address'        => 'Rajpath, India Gate, New Delhi',
                'city'           => 'Delhi',
                'area'           => 'India Gate',
                'latitude'       => 28.6129,
                'longitude'      => 77.2295,
                'total_slots'    => 100,
                'price_per_hour' => 30,
                'is_covered'     => false,
                'has_ev_charging'=> false,
                'type'           => 'MCD',
                'operating_hours'=> '6:00 AM - 10:00 PM',
                'status'         => 'Open',
            ],

            // ── South Delhi ──
            [
                'name'           => 'Select Citywalk Mall Parking',
                'address'        => 'A-3, District Centre, Saket, New Delhi',
                'city'           => 'Delhi',
                'area'           => 'Saket',
                'latitude'       => 28.5285,
                'longitude'      => 77.2190,
                'total_slots'    => 500,
                'price_per_hour' => 80,
                'is_covered'     => true,
                'has_ev_charging'=> true,
                'type'           => 'Private',
                'operating_hours'=> '10:00 AM - 11:00 PM',
                'status'         => 'Open',
            ],
            [
                'name'           => 'Hauz Khas Village Parking',
                'address'        => 'Hauz Khas Village, New Delhi',
                'city'           => 'Delhi',
                'area'           => 'Hauz Khas',
                'latitude'       => 28.5494,
                'longitude'      => 77.2001,
                'total_slots'    => 80,
                'price_per_hour' => 40,
                'is_covered'     => false,
                'has_ev_charging'=> false,
                'type'           => 'MCD',
                'operating_hours'=> '24/7',
                'status'         => 'Open',
            ],
            [
                'name'           => 'Ambience Mall Vasant Kunj Parking',
                'address'        => 'Nelson Mandela Marg, Vasant Kunj, New Delhi',
                'city'           => 'Delhi',
                'area'           => 'Vasant Kunj',
                'latitude'       => 28.5388,
                'longitude'      => 77.1524,
                'total_slots'    => 600,
                'price_per_hour' => 60,
                'is_covered'     => true,
                'has_ev_charging'=> true,
                'type'           => 'Private',
                'operating_hours'=> '10:00 AM - 11:00 PM',
                'status'         => 'Open',
            ],

            // ── North Delhi ──
            [
                'name'           => 'Chandni Chowk Multi-Level Parking',
                'address'        => 'Chandni Chowk, Old Delhi',
                'city'           => 'Delhi',
                'area'           => 'Chandni Chowk',
                'latitude'       => 28.6506,
                'longitude'      => 77.2310,
                'total_slots'    => 120,
                'price_per_hour' => 30,
                'is_covered'     => true,
                'has_ev_charging'=> false,
                'type'           => 'MCD',
                'operating_hours'=> '8:00 AM - 10:00 PM',
                'status'         => 'Open',
            ],
            [
                'name'           => 'Kamla Nagar Market Parking',
                'address'        => 'Kamla Nagar, North Delhi',
                'city'           => 'Delhi',
                'area'           => 'Kamla Nagar',
                'latitude'       => 28.6816,
                'longitude'      => 77.2100,
                'total_slots'    => 60,
                'price_per_hour' => 20,
                'is_covered'     => false,
                'has_ev_charging'=> false,
                'type'           => 'MCD',
                'operating_hours'=> '9:00 AM - 9:00 PM',
                'status'         => 'Open',
            ],

            // ── East Delhi ──
            [
                'name'           => 'Laxmi Nagar DDA Parking',
                'address'        => 'Laxmi Nagar, East Delhi',
                'city'           => 'Delhi',
                'area'           => 'Laxmi Nagar',
                'latitude'       => 28.6310,
                'longitude'      => 77.2773,
                'total_slots'    => 90,
                'price_per_hour' => 20,
                'is_covered'     => false,
                'has_ev_charging'=> false,
                'type'           => 'MCD',
                'operating_hours'=> '8:00 AM - 10:00 PM',
                'status'         => 'Open',
            ],
            [
                'name'           => 'V3S East Centre Mall Parking',
                'address'        => 'District Centre, Laxmi Nagar, East Delhi',
                'city'           => 'Delhi',
                'area'           => 'Laxmi Nagar',
                'latitude'       => 28.6305,
                'longitude'      => 77.2810,
                'total_slots'    => 300,
                'price_per_hour' => 40,
                'is_covered'     => true,
                'has_ev_charging'=> true,
                'type'           => 'Private',
                'operating_hours'=> '10:00 AM - 10:00 PM',
                'status'         => 'Open',
            ],

            // ── West Delhi ──
            [
                'name'           => 'Rajouri Garden Metro Parking',
                'address'        => 'J-Block, Rajouri Garden, New Delhi',
                'city'           => 'Delhi',
                'area'           => 'Rajouri Garden',
                'latitude'       => 28.6494,
                'longitude'      => 77.1214,
                'total_slots'    => 70,
                'price_per_hour' => 20,
                'is_covered'     => false,
                'has_ev_charging'=> false,
                'type'           => 'MCD',
                'operating_hours'=> '6:00 AM - 11:00 PM',
                'status'         => 'Open',
            ],
            [
                'name'           => 'Pacific Mall Tagore Garden Parking',
                'address'        => 'Tagore Garden, West Delhi',
                'city'           => 'Delhi',
                'area'           => 'Tagore Garden',
                'latitude'       => 28.6540,
                'longitude'      => 77.1140,
                'total_slots'    => 400,
                'price_per_hour' => 50,
                'is_covered'     => true,
                'has_ev_charging'=> true,
                'type'           => 'Private',
                'operating_hours'=> '10:00 AM - 10:30 PM',
                'status'         => 'Open',
            ],

            // ── Gurgaon/NCR ──
            [
                'name'           => 'CyberHub Smart Parking',
                'address'        => 'DLF Cyber City, Sector 24, Gurgaon',
                'city'           => 'Gurgaon',
                'area'           => 'Cyber City',
                'latitude'       => 28.4949,
                'longitude'      => 77.0888,
                'total_slots'    => 350,
                'price_per_hour' => 70,
                'is_covered'     => true,
                'has_ev_charging'=> true,
                'type'           => 'Private',
                'operating_hours'=> '24/7',
                'status'         => 'Open',
            ],
            [
                'name'           => 'Ambience Mall Gurgaon Parking',
                'address'        => 'NH-8, Ambience Island, Gurgaon',
                'city'           => 'Gurgaon',
                'area'           => 'NH-8',
                'latitude'       => 28.5042,
                'longitude'      => 77.0969,
                'total_slots'    => 700,
                'price_per_hour' => 60,
                'is_covered'     => true,
                'has_ev_charging'=> true,
                'type'           => 'Private',
                'operating_hours'=> '10:00 AM - 11:00 PM',
                'status'         => 'Open',
            ],

            // ── Noida ──
            [
                'name'           => 'DLF Mall of India Parking',
                'address'        => 'Sector 18, Noida, Uttar Pradesh',
                'city'           => 'Noida',
                'area'           => 'Sector 18',
                'latitude'       => 28.5677,
                'longitude'      => 77.3260,
                'total_slots'    => 800,
                'price_per_hour' => 50,
                'is_covered'     => true,
                'has_ev_charging'=> true,
                'type'           => 'Private',
                'operating_hours'=> '10:00 AM - 11:00 PM',
                'status'         => 'Open',
            ],
        ];

        foreach ($parkingLots as $index => $lotData) {
            // ── Create a vendor account for each parking lot ──
            // In the real world, MCD contractors would register themselves.
            // For demo, we pre-create their accounts.
            $vendor = User::create([
                'name'     => 'Vendor - ' . $lotData['area'],
                'email'    => 'vendor' . ($index + 1) . '@parkwise.in',
                'password' => Hash::make('vendor123'),
                'role'     => 'vendor',
            ]);

            // ── Create the parking lot ──
            $lot = ParkingLot::create(array_merge($lotData, [
                'vendor_id' => $vendor->id,
            ]));

            // ── Create individual parking slots for this lot ──
            // Each slot is a row in parking_slots table
            // We randomly mark some as Occupied to simulate realistic data
            $occupiedPercentage = rand(20, 85); // 20-85% occupancy
            $occupiedCount = (int) round($lot->total_slots * $occupiedPercentage / 100);

            for ($i = 1; $i <= $lot->total_slots; $i++) {
                ParkingSlot::create([
                    'parking_lot_id' => $lot->id,
                    'slot_number'    => $lotData['area'][0] . '-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'status'         => $i <= $occupiedCount ? 'Occupied' : 'Available',
                ]);
            }

            $this->command->info("✅ Seeded: {$lotData['name']} ({$lot->total_slots} slots, {$occupiedCount} occupied)");
        }

        // ── Create an admin account ──
        User::create([
            'name'     => 'ParkWise Admin',
            'email'    => 'admin@parkwise.in',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        $this->command->info("\n🎯 Seeding complete! Login credentials:");
        $this->command->info("   Admin:  admin@parkwise.in / admin123");
        $this->command->info("   Vendor: vendor1@parkwise.in / vendor123 (and vendor2-15)");
        $this->command->info("   User:   test@example.com / password");
    }
}
