<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('My Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-[#0B0F19] min-h-screen text-white">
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
                    <div class="text-3xl font-bold text-white">14</div>
                </div>
                <div class="bg-white/5 border border-white/10 rounded-2xl p-6 shadow-xl backdrop-blur-md">
                    <div class="text-gray-400 text-sm mb-2">Money Saved</div>
                    <div class="text-3xl font-bold text-emerald-400">₹450</div>
                </div>
                <div class="bg-white/5 border border-white/10 rounded-2xl p-6 shadow-xl backdrop-blur-md">
                    <div class="text-gray-400 text-sm mb-2">Favorite Zone</div>
                    <div class="text-xl font-bold text-indigo-400 mt-1">Connaught Place</div>
                </div>
                <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl p-6 shadow-xl shadow-indigo-500/20 text-white flex flex-col justify-center items-start">
                    <div class="text-indigo-100 text-sm mb-1">Current Status</div>
                    <div class="text-2xl font-bold flex items-center gap-2">
                        <span class="w-3 h-3 bg-emerald-400 rounded-full animate-pulse"></span> Parked
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Active Booking Panel -->
                <div class="lg:col-span-2 space-y-8">
                    @if($activeBooking)
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-8 shadow-xl backdrop-blur-md">
                        <div class="flex justify-between items-start mb-6 border-b border-white/10 pb-4">
                            <div>
                                <h3 class="text-xl font-bold text-white">Active Booking</h3>
                                <p class="text-gray-400 text-sm mt-1">{{ $activeBooking->parkingSlot->parkingLot->name ?? 'Connaught Place' }} • Slot {{ $activeBooking->parkingSlot->slot_number ?? 'Any' }}</p>
                            </div>
                            <div class="px-3 py-1 bg-emerald-500/20 text-emerald-400 text-sm rounded-full border border-emerald-500/30">
                                Ongoing
                            </div>
                        </div>

                        <div class="flex flex-col md:flex-row gap-8 items-center">
                            <!-- QR Code Mock -->
                            <div class="w-40 h-40 bg-white rounded-xl p-2 flex-shrink-0">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=PARKWISE-BOOKING-{{ $activeBooking->id }}" alt="QR Code" class="w-full h-full rounded-lg">
                            </div>
                            
                            <div class="flex-grow space-y-4 w-full">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-xs text-gray-400">Entry Time</p>
                                        <p class="text-white font-medium">{{ \Carbon\Carbon::parse($activeBooking->start_time)->format('M d, h:i A') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-400">Duration</p>
                                        <p class="text-indigo-400 font-bold" id="live-timer" data-seconds="{{ \Carbon\Carbon::parse($activeBooking->start_time)->diffInSeconds(now()) }}">00:00:00</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-400">Vehicle</p>
                                        <p class="text-white font-medium">DL 4C AB 1234</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-400">Total Charges</p>
                                        <p class="text-white font-medium">₹{{ number_format($activeBooking->total_amount, 2) }}</p>
                                    </div>
                                </div>
                                <div class="pt-4 flex gap-3">
                                    <button class="flex-1 bg-red-500/10 hover:bg-red-500/20 text-red-400 border border-red-500/30 py-2.5 rounded-lg font-medium transition-colors">Extend Time</button>
                                    <button class="flex-1 bg-indigo-500 hover:bg-indigo-600 text-white py-2.5 rounded-lg font-medium transition-colors shadow-lg shadow-indigo-500/20">Checkout</button>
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
                        <div class="space-y-4">
                            <div class="flex justify-between items-center p-4 bg-white/5 rounded-xl border border-white/5">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-lg bg-indigo-500/20 flex items-center justify-center text-indigo-400">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                    <div>
                                        <p class="text-white font-medium">Cyber Hub Smart Park</p>
                                        <p class="text-xs text-gray-400">Yesterday, 14:00 - 16:30</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-white font-bold">₹150</p>
                                    <p class="text-xs text-emerald-400">Saved ₹30</p>
                                </div>
                            </div>
                            <!-- More items... -->
                        </div>
                    </div>
                </div>

                <!-- Live Map Widget -->
                <div class="bg-white/5 border border-white/10 rounded-2xl p-1 shadow-xl backdrop-blur-md overflow-hidden h-[400px] lg:h-auto relative">
                    <div class="absolute top-4 left-4 z-10 bg-[#0B0F19]/80 backdrop-blur-md border border-white/10 px-4 py-2 rounded-lg">
                        <h3 class="text-white font-medium text-sm">Navigation to Slot</h3>
                    </div>
                    <div id="mini-map" class="w-full h-full rounded-xl"></div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .leaflet-layer { filter: invert(100%) hue-rotate(180deg) brightness(95%) contrast(90%); }
</style>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const map = L.map('mini-map').setView([28.6304, 77.2177], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
        L.marker([28.6304, 77.2177]).addTo(map).bindPopup('Your Slot');
        
        const timerEl = document.getElementById('live-timer');
        if (timerEl) {
            let seconds = parseInt(timerEl.getAttribute('data-seconds')) || 0;
            setInterval(() => {
                seconds++;
                const h = Math.floor(seconds / 3600).toString().padStart(2, '0');
                const m = Math.floor((seconds % 3600) / 60).toString().padStart(2, '0');
                const s = (seconds % 60).toString().padStart(2, '0');
                timerEl.innerText = `${h}:${m}:${s}`;
            }, 1000);
        }
    });
</script>
