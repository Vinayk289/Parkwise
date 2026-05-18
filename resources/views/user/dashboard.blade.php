<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('My Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-[#0B0F19] min-h-screen text-white" x-data="{ showReceipt: false, showExtend: false }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-green-500/20 border border-green-500/30 text-green-400 font-medium flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ session('success') }}
                </div>
            @endif

            <!-- User Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white/5 border border-white/10 rounded-2xl p-6 shadow-xl backdrop-blur-md">
                    <div class="text-gray-400 text-sm mb-2">Total Bookings</div>
                    <div class="text-3xl font-bold text-white">{{ \App\Models\Booking::where('user_id', auth()->id())->count() }}</div>
                </div>
                <div class="bg-white/5 border border-white/10 rounded-2xl p-6 shadow-xl backdrop-blur-md">
                    <div class="text-gray-400 text-sm mb-2">Total Spent</div>
                    <div class="text-3xl font-bold text-emerald-400">₹{{ number_format(\App\Models\Booking::where('user_id', auth()->id())->sum('total_amount'), 0) }}</div>
                </div>
                <div class="bg-white/5 border border-white/10 rounded-2xl p-6 shadow-xl backdrop-blur-md">
                    <div class="text-gray-400 text-sm mb-2">Completed</div>
                    <div class="text-3xl font-bold text-indigo-400">{{ \App\Models\Booking::where('user_id', auth()->id())->where('status', 'Completed')->count() }}</div>
                </div>
                <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl p-6 shadow-xl shadow-indigo-500/20 text-white flex flex-col justify-center items-start">
                    <div class="text-indigo-100 text-sm mb-1">Current Status</div>
                    <div class="text-2xl font-bold flex items-center gap-2">
                        @if($activeBooking)
                            <span class="w-3 h-3 bg-emerald-400 rounded-full animate-pulse"></span> Parked
                        @else
                            <span class="w-3 h-3 bg-gray-400 rounded-full"></span> Free
                        @endif
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Active Booking Panel -->
                <div class="lg:col-span-2 space-y-8">
                    @if($activeBooking)
                    @php
                        $bookedEndTime = \Carbon\Carbon::parse($activeBooking->end_time);
                        $bookedStartTime = \Carbon\Carbon::parse($activeBooking->start_time);
                        $bookedDurationSec = $bookedStartTime->diffInSeconds($bookedEndTime);
                        $elapsedSec = $bookedStartTime->diffInSeconds(now());
                        $pricePerHour = $activeBooking->parkingSlot->parkingLot->price_per_hour ?? 40;
                        $isOvertime = now()->gt($bookedEndTime);
                        $overtimeSec = $isOvertime ? $bookedEndTime->diffInSeconds(now()) : 0;
                    @endphp
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-8 shadow-xl backdrop-blur-md">
                        <div class="flex justify-between items-start mb-6 border-b border-white/10 pb-4">
                            <div>
                                <h3 class="text-xl font-bold text-white">Active Booking</h3>
                                <p class="text-gray-400 text-sm mt-1">{{ $activeBooking->parkingSlot->parkingLot->name ?? 'Parking Lot' }} • Slot {{ $activeBooking->parkingSlot->slot_number ?? 'Any' }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-3 py-1 text-sm rounded-full border {{ ($activeBooking->payment_method ?? 'cash') === 'upi' ? 'bg-purple-500/20 text-purple-400 border-purple-500/30' : 'bg-yellow-500/20 text-yellow-400 border-yellow-500/30' }}">
                                    {{ ($activeBooking->payment_method ?? 'cash') === 'upi' ? '📱 UPI' : '💵 Cash' }}
                                </span>
                                <span class="px-3 py-1 bg-emerald-500/20 text-emerald-400 text-sm rounded-full border border-emerald-500/30">
                                    Ongoing
                                </span>
                            </div>
                        </div>

                        <div class="flex flex-col md:flex-row gap-8 items-center">
                            <!-- QR Code -->
                            <div class="w-40 h-40 bg-white rounded-xl p-2 flex-shrink-0">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=PARKWISE-BOOKING-{{ $activeBooking->id }}" alt="QR Code" class="w-full h-full rounded-lg">
                            </div>
                            
                            <div class="flex-grow space-y-4 w-full">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-xs text-gray-400">Entry Time</p>
                                        <p class="text-white font-medium">{{ $bookedStartTime->format('M d, h:i A') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-400">Booked Until</p>
                                        <p class="text-white font-medium">{{ $bookedEndTime->format('h:i A') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-400">Time Elapsed</p>
                                        <p class="text-indigo-400 font-bold" id="live-timer" 
                                           data-seconds="{{ $elapsedSec }}"
                                           data-booked-seconds="{{ $bookedDurationSec }}"
                                           data-price-per-hour="{{ $pricePerHour }}"
                                           data-base-amount="{{ $activeBooking->total_amount }}">00:00:00</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-400">Total Charges</p>
                                        <p class="text-white font-medium" id="live-charges">₹{{ number_format($activeBooking->total_amount, 2) }}</p>
                                    </div>
                                </div>

                                <!-- Overtime warning -->
                                <div id="overtime-banner" class="hidden p-3 rounded-xl bg-red-500/10 border border-red-500/30 text-sm">
                                    <p class="text-red-400 font-medium">⚠️ Overtime! Extra time: <span id="overtime-text" class="font-bold">00:00</span></p>
                                    <p class="text-red-300 text-xs mt-1">Extra charge accumulating: <span id="overtime-charge" class="font-bold">₹0</span> (₹{{ $pricePerHour }}/hr)</p>
                                </div>

                                <div class="pt-4 flex gap-3">
                                    <button @click="showExtend = true" class="flex-1 bg-amber-500/10 hover:bg-amber-500/20 text-amber-400 border border-amber-500/30 py-2.5 rounded-lg font-medium transition-colors">⏰ Extend Time</button>
                                    <button @click="showReceipt = true" class="flex-1 bg-white/10 hover:bg-white/20 text-white py-2.5 rounded-lg font-medium transition-colors shadow-lg shadow-black/20 border border-white/10">🧾 View Receipt</button>
                                    <form method="POST" action="{{ route('booking.checkout', $activeBooking->id) }}" class="flex-1">
                                        @csrf
                                        <button type="submit" class="w-full bg-indigo-500 hover:bg-indigo-600 text-white py-2.5 rounded-lg font-medium transition-colors shadow-lg shadow-indigo-500/20">✅ Checkout</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>


                    @else
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-8 shadow-xl backdrop-blur-md flex flex-col items-center justify-center min-h-[300px]">
                        <svg class="w-16 h-16 text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        <h3 class="text-xl font-bold text-white mb-2">No Active Bookings</h3>
                        <p class="text-gray-400 mb-6 text-center">You don't have any ongoing parking sessions right now.</p>
                        <a href="{{ route('live-map') }}" class="px-6 py-2 bg-indigo-500 hover:bg-indigo-600 text-white rounded-lg font-medium transition-colors">Find Parking</a>
                    </div>
                    @endif

                    <!-- Recent History -->
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-8 shadow-xl backdrop-blur-md">
                        <h3 class="text-xl font-bold text-white mb-6">Recent History</h3>
                        @php
                            $pastBookings = \App\Models\Booking::with('parkingSlot.parkingLot')
                                ->where('user_id', auth()->id())
                                ->where('status', 'Completed')
                                ->latest()
                                ->take(5)
                                ->get();
                        @endphp
                        @if($pastBookings->isEmpty())
                            <p class="text-gray-400 text-center py-4">No completed bookings yet.</p>
                        @else
                        <div class="space-y-4">
                            @foreach($pastBookings as $past)
                            <div class="flex justify-between items-center p-4 bg-white/5 rounded-xl border border-white/5">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-lg bg-indigo-500/20 flex items-center justify-center text-indigo-400">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                    <div>
                                        <p class="text-white font-medium">{{ $past->parkingSlot->parkingLot->name ?? 'Parking' }}</p>
                                        <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($past->start_time)->format('M d, h:i A') }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-white font-bold">₹{{ number_format($past->total_amount, 0) }}</p>
                                    <p class="text-xs {{ ($past->payment_method ?? 'cash') === 'upi' ? 'text-purple-400' : 'text-yellow-400' }}">{{ ($past->payment_method ?? 'cash') === 'upi' ? '📱 UPI' : '💵 Cash' }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
                <!-- Right Column -->
                <div class="space-y-8">
                    <!-- My Vehicles -->
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-6 shadow-xl backdrop-blur-md" x-data="{ showAddVehicle: false }">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-white">🚗 My Vehicles</h3>
                            <button @click="showAddVehicle = !showAddVehicle" class="text-indigo-400 text-sm hover:text-indigo-300 font-medium">+ Add</button>
                        </div>

                        <!-- Add Vehicle Form -->
                        <div x-show="showAddVehicle" x-transition class="mb-4 p-4 bg-white/5 rounded-xl border border-white/10">
                            <form method="POST" action="{{ route('vehicles.store') }}">
                                @csrf
                                <div class="space-y-3">
                                    <input type="text" name="plate_number" required placeholder="Plate Number (e.g. DL 4C AB 1234)" class="w-full bg-[#0B0F19] border border-white/10 rounded-lg p-2.5 text-white text-sm focus:outline-none focus:border-indigo-500">
                                    <div class="flex gap-2">
                                        <select name="vehicle_type" class="flex-1 bg-[#0B0F19] border border-white/10 rounded-lg p-2.5 text-white text-sm">
                                            <option value="Car">🚗 Car</option>
                                            <option value="Bike">🏍️ Bike</option>
                                            <option value="SUV">🚙 SUV</option>
                                            <option value="Auto">🛺 Auto</option>
                                        </select>
                                        <input type="text" name="nickname" placeholder="Nickname (optional)" class="flex-1 bg-[#0B0F19] border border-white/10 rounded-lg p-2.5 text-white text-sm focus:outline-none focus:border-indigo-500">
                                    </div>
                                    <button type="submit" class="w-full bg-indigo-500 hover:bg-indigo-600 text-white py-2 rounded-lg text-sm font-medium transition-colors">Save Vehicle</button>
                                </div>
                            </form>
                        </div>

                        @if($vehicles->isEmpty())
                            <p class="text-gray-500 text-sm text-center py-4">No vehicles added yet.</p>
                        @else
                            <div class="space-y-2">
                                @foreach($vehicles as $vehicle)
                                <div class="flex justify-between items-center p-3 bg-white/5 rounded-xl border border-white/5">
                                    <div>
                                        <p class="text-white font-medium text-sm">{{ $vehicle->plate_number }}</p>
                                        <p class="text-xs text-gray-400">{{ $vehicle->vehicle_type }}{{ $vehicle->nickname ? ' • '.$vehicle->nickname : '' }}</p>
                                    </div>
                                    <form method="POST" action="{{ route('vehicles.delete', $vehicle->id) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-300 text-xs">✕</button>
                                    </form>
                                </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Mini Map -->
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-1 shadow-xl backdrop-blur-md overflow-hidden h-[300px] relative">
                        <div class="absolute top-4 left-4 z-20 bg-[#0B0F19]/80 backdrop-blur-md border border-white/10 px-4 py-2 rounded-lg">
                            <h3 class="text-white font-medium text-sm">Navigation to Slot</h3>
                        </div>
                        <div id="mini-map" class="w-full h-full rounded-xl"></div>
                    </div>
                </div>

            </div>
        </div>

        @if($activeBooking)
        @php
            $modalPricePerHour = $activeBooking->parkingSlot->parkingLot->price_per_hour ?? 40;
            $modalStartTime = \Carbon\Carbon::parse($activeBooking->start_time);
            $modalEndTime = \Carbon\Carbon::parse($activeBooking->end_time);
        @endphp
        <!-- Extend Time Modal (at page root for z-index) -->
        <div x-show="showExtend" class="fixed inset-0 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" style="display: none; z-index: 99999;" x-transition>
            <div @click.away="showExtend = false" class="bg-[#0B0F19] border border-white/10 text-white rounded-2xl p-8 w-full max-w-sm shadow-2xl relative">
                <button @click="showExtend = false" class="absolute top-4 right-4 text-gray-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
                
                <h3 class="text-xl font-bold mb-2">⏰ Extend Parking</h3>
                <p class="text-gray-400 text-sm mb-6">Rate: ₹{{ $modalPricePerHour }}/hour</p>

                <form method="POST" action="{{ route('booking.extend', $activeBooking->id) }}">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-400 text-sm mb-2">Extend by (hours)</label>
                            <select name="hours" class="w-full bg-[#1a1f2e] border border-white/10 rounded-xl p-3 text-white">
                                <option value="1">1 Hour — ₹{{ $modalPricePerHour }}</option>
                                <option value="2">2 Hours — ₹{{ $modalPricePerHour * 2 }}</option>
                                <option value="3">3 Hours — ₹{{ $modalPricePerHour * 3 }}</option>
                                <option value="4">4 Hours — ₹{{ $modalPricePerHour * 4 }}</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-white py-3 rounded-xl font-bold transition-colors">
                            Extend Booking
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Receipt Modal (at page root for z-index) -->
        <div x-show="showReceipt" class="fixed inset-0 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" style="display: none; z-index: 99999;" x-transition>
            <div @click.away="showReceipt = false" class="bg-white text-gray-900 rounded-2xl p-8 w-full max-w-sm shadow-2xl relative font-mono">
                <button @click="showReceipt = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
                
                <div class="text-center mb-6 border-b-2 border-dashed border-gray-300 pb-6">
                    <h3 class="text-2xl font-black tracking-tight uppercase">Parkwise</h3>
                    <p class="text-xs text-gray-500 mt-1">Smart Parking Receipt</p>
                    <p class="text-xs font-bold mt-2">{{ $activeBooking->parkingSlot->parkingLot->name ?? 'Parking Lot' }}</p>
                </div>
                
                <div class="space-y-3 text-sm mb-6 border-b-2 border-dashed border-gray-300 pb-6">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Booking ID</span>
                        <span class="font-bold">#{{ str_pad($activeBooking->id, 6, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Date</span>
                        <span class="font-bold">{{ $modalStartTime->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Time</span>
                        <span class="font-bold">{{ $modalStartTime->format('h:i A') }} - {{ $modalEndTime->format('h:i A') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Slot</span>
                        <span class="font-bold">{{ $activeBooking->parkingSlot->slot_number ?? 'Any' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Vehicle</span>
                        <span class="font-bold">{{ $activeBooking->vehicle_plate ?? 'Guest Vehicle' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Payment</span>
                        <span class="font-bold px-2 py-0.5 rounded text-xs {{ ($activeBooking->payment_method ?? 'cash') === 'upi' ? 'bg-purple-100 text-purple-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ ($activeBooking->payment_method ?? 'cash') === 'upi' ? '📱 UPI Paid' : '💵 Cash' }}
                        </span>
                    </div>
                    <div class="flex justify-between mt-4">
                        <span class="text-gray-500">Parking Fee</span>
                        <span class="font-bold">₹{{ number_format($activeBooking->total_amount, 2) }}</span>
                    </div>
                </div>
                
                <div class="flex justify-between items-center text-xl font-black">
                    <span>TOTAL</span>
                    <span>₹{{ number_format($activeBooking->total_amount, 2) }}</span>
                </div>
                
                <div class="mt-8 text-center text-xs text-gray-500">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=PARKWISE-BOOKING-{{ $activeBooking->id }}" alt="QR Code" class="mx-auto w-24 h-24 mb-4">
                    <p>Thank you for using Parkwise!</p>
                    <p>Drive safe.</p>
                </div>
            </div>
        </div>
        @endif
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        /* Force map to stay below modals */
        #mini-map { z-index: 1 !important; }
        .leaflet-pane { z-index: 1 !important; }
        .leaflet-top, .leaflet-bottom { z-index: 2 !important; }
    </style>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var map = L.map('mini-map').setView([28.6304, 77.2177], 15);
            L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
                attribution: '© OSM © CARTO',
                subdomains: 'abcd'
            }).addTo(map);
            L.marker([28.6304, 77.2177]).addTo(map).bindPopup('Your Slot');
            
            setTimeout(function() { map.invalidateSize(); }, 500);

            // Live timer + overtime tracker
            var timerEl = document.getElementById('live-timer');
            if (timerEl) {
                var seconds = parseInt(timerEl.getAttribute('data-seconds')) || 0;
                var bookedSeconds = parseInt(timerEl.getAttribute('data-booked-seconds')) || 3600;
                var pricePerHour = parseFloat(timerEl.getAttribute('data-price-per-hour')) || 40;
                var baseAmount = parseFloat(timerEl.getAttribute('data-base-amount')) || 0;
                var chargesEl = document.getElementById('live-charges');
                var overtimeBanner = document.getElementById('overtime-banner');
                var overtimeText = document.getElementById('overtime-text');
                var overtimeCharge = document.getElementById('overtime-charge');

                setInterval(function() {
                    seconds++;
                    var h = Math.floor(seconds / 3600).toString().padStart(2, '0');
                    var m = Math.floor((seconds % 3600) / 60).toString().padStart(2, '0');
                    var s = (seconds % 60).toString().padStart(2, '0');
                    timerEl.innerText = h + ':' + m + ':' + s;

                    // Check if overtime
                    if (seconds > bookedSeconds) {
                        timerEl.style.color = '#f87171'; // red
                        overtimeBanner.classList.remove('hidden');

                        var extraSec = seconds - bookedSeconds;
                        var extraMin = Math.floor(extraSec / 60);
                        var extraHr = Math.floor(extraMin / 60);
                        var remMin = extraMin % 60;
                        overtimeText.innerText = extraHr + 'h ' + remMin + 'm';

                        var extraCost = (extraSec / 3600) * pricePerHour;
                        overtimeCharge.innerText = '₹' + extraCost.toFixed(0);
                        chargesEl.innerText = '₹' + (baseAmount + extraCost).toFixed(2);
                        chargesEl.style.color = '#f87171';
                    }
                }, 1000);
            }
        });
    </script>
</x-app-layout>

