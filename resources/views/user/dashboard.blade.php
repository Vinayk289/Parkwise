<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('My Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-[#0B0F19] min-h-screen text-white" x-data="{ showReceipt: false, showExtend: false, showPastReceipt: false, selectedPastId: null }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-green-500/20 border border-green-500/30 text-green-400 font-medium flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 rounded-xl bg-red-500/20 border border-red-500/30 text-red-400 font-medium flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    {{ session('error') }}
                </div>
            @endif

            <!-- User Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
                <div class="bg-white/[0.02] border border-white/5 hover:bg-white/[0.04] transition-all duration-300 rounded-3xl p-7 shadow-2xl backdrop-blur-xl relative overflow-hidden group">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="text-gray-400 text-sm font-medium mb-3 tracking-wide uppercase">Total Bookings</div>
                    <div class="text-4xl font-bold font-heading text-white tracking-tight">{{ \App\Models\Booking::where('user_id', auth()->id())->count() }}</div>
                </div>
                <div class="bg-white/[0.02] border border-white/5 hover:bg-white/[0.04] transition-all duration-300 rounded-3xl p-7 shadow-2xl backdrop-blur-xl relative overflow-hidden group">
                    <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="text-gray-400 text-sm font-medium mb-3 tracking-wide uppercase">Total Spent</div>
                    <div class="text-4xl font-bold font-heading text-emerald-400 tracking-tight">₹{{ number_format(\App\Models\Booking::where('user_id', auth()->id())->sum('total_amount'), 0) }}</div>
                </div>
                <div class="bg-white/[0.02] border border-white/5 hover:bg-white/[0.04] transition-all duration-300 rounded-3xl p-7 shadow-2xl backdrop-blur-xl relative overflow-hidden group">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="text-gray-400 text-sm font-medium mb-3 tracking-wide uppercase">Completed</div>
                    <div class="text-4xl font-bold font-heading text-indigo-400 tracking-tight">{{ \App\Models\Booking::where('user_id', auth()->id())->where('status', 'Completed')->count() }}</div>
                </div>
                <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-3xl p-7 shadow-2xl shadow-indigo-500/20 text-white flex flex-col justify-center items-start relative overflow-hidden transform hover:-translate-y-1 transition-transform duration-300">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white opacity-10 rounded-full blur-2xl"></div>
                    <div class="text-indigo-100 text-sm font-medium mb-3 tracking-wide uppercase">Current Status</div>
                    <div class="text-3xl font-bold font-heading flex items-center gap-3">
                        @if($activeBooking)
                            <span class="w-3 h-3 bg-emerald-400 rounded-full animate-pulse shadow-[0_0_10px_rgba(52,211,153,0.8)]"></span> Parked
                        @else
                            <span class="w-3 h-3 bg-white/50 rounded-full"></span> Free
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
                    <div class="bg-white/[0.02] border border-white/5 rounded-3xl p-8 md:p-10 shadow-2xl backdrop-blur-xl relative overflow-hidden group">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-indigo-500/5 rounded-full blur-3xl -mr-20 -mt-20"></div>
                        <div class="flex justify-between items-start mb-8 border-b border-white/5 pb-6 relative z-10">
                            <div>
                                <h3 class="text-2xl font-bold font-heading text-white">Active Booking</h3>
                                <p class="text-gray-400 text-sm mt-2 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    {{ $activeBooking->parkingSlot->parkingLot->name ?? 'Parking Lot' }} • Slot {{ $activeBooking->parkingSlot->slot_number ?? 'Any' }}
                                </p>
                            </div>
                            <div class="flex flex-col sm:flex-row items-end sm:items-center gap-3">
                                <span class="px-4 py-1.5 text-xs font-semibold uppercase tracking-wider rounded-full border {{ ($activeBooking->payment_method ?? 'cash') === 'upi' ? 'bg-purple-500/10 text-purple-400 border-purple-500/20' : 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' }}">
                                    Pay at Checkout
                                </span>
                                @if($activeBooking->status === 'Pending Check-In')
                                    <span class="px-4 py-1.5 bg-amber-500/10 text-amber-400 text-xs font-semibold uppercase tracking-wider rounded-full border border-amber-500/20 flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span> Pending Check-In
                                    </span>
                                @else
                                    <span class="px-4 py-1.5 bg-emerald-500/10 text-emerald-400 text-xs font-semibold uppercase tracking-wider rounded-full border border-emerald-500/20 flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.8)]"></span> Ongoing
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-col md:flex-row gap-10 items-center relative z-10">
                            <!-- QR Code -->
                            <div class="w-44 h-44 bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-3 flex-shrink-0 shadow-[0_0_30px_rgba(255,255,255,0.05)] hover:scale-105 transition-transform duration-300">
                                <div class="bg-white w-full h-full rounded-xl p-2">
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=PARKWISE-BOOKING-{{ $activeBooking->id }}" alt="QR Code" class="w-full h-full rounded-lg mix-blend-multiply">
                                </div>
                            </div>
                            
                            <div class="flex-grow space-y-6 w-full">
                                <div class="grid grid-cols-2 gap-6 bg-black/20 rounded-2xl p-6 border border-white/5">
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-1">Entry Time</p>
                                        <p class="text-white font-medium text-lg">{{ $bookedStartTime->format('M d, h:i A') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-1">Booked Until</p>
                                        <p class="text-white font-medium text-lg">{{ $bookedEndTime->format('h:i A') }}</p>
                                    </div>
                                    @if($activeBooking->status === 'Pending Check-In')
                                        <div class="col-span-2 bg-amber-500/5 border border-amber-500/20 rounded-xl p-4 text-center text-sm text-amber-400/90 leading-relaxed mt-2">
                                            <span class="block mb-1">⚠️ <strong class="text-amber-400">Action Required:</strong></span>
                                            You must check-in within 5 minutes of your booked start time, otherwise this booking will be automatically cancelled.
                                        </div>
                                    @else
                                        <div>
                                            <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-1">Time Elapsed</p>
                                            <p class="text-indigo-400 font-bold text-2xl font-mono tracking-tight" id="live-timer" 
                                               data-seconds="{{ $elapsedSec }}"
                                               data-booked-seconds="{{ $bookedDurationSec }}"
                                               data-price-per-hour="{{ $pricePerHour }}"
                                               data-base-amount="{{ $activeBooking->total_amount }}">00:00:00</p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-1">Total Charges</p>
                                            <p class="text-emerald-400 font-bold text-2xl" id="live-charges">₹{{ number_format($activeBooking->total_amount, 2) }}</p>
                                        </div>
                                    @endif
                                </div>

                                @if($activeBooking->status !== 'Pending Check-In')
                                    <!-- Overtime warning -->
                                    <div id="overtime-banner" class="hidden p-4 rounded-2xl bg-red-500/10 border border-red-500/20 text-sm backdrop-blur-sm">
                                        <p class="text-red-400 font-medium flex items-center gap-2">
                                            <svg class="w-5 h-5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            Overtime! Extra time: <span id="overtime-text" class="font-bold text-red-300">00:00</span>
                                        </p>
                                        <p class="text-red-400/70 text-xs mt-1.5 ml-7">Extra charge accumulating: <span id="overtime-charge" class="font-bold text-white">₹0</span> (₹{{ $pricePerHour }}/hr)</p>
                                    </div>
                                @endif

                                <div class="pt-2 flex flex-col sm:flex-row gap-4">
                                    @if($activeBooking->status === 'Pending Check-In')
                                        @php
                                            $isEarly = now()->lt($bookedStartTime);
                                        @endphp
                                        <form method="POST" action="{{ route('booking.cancel', $activeBooking->id) }}" class="flex-none">
                                            @csrf
                                            <button type="submit" onclick="return confirm('Are you sure you want to cancel this booking?')" class="w-full sm:w-auto bg-transparent hover:bg-red-500/10 text-red-400 border border-red-500/30 py-3.5 px-6 rounded-xl font-semibold transition-all duration-300 hover:border-red-500/50">
                                                Cancel Booking
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('booking.checkin', $activeBooking->id) }}" class="flex-1">
                                            @csrf
                                            <button type="submit" @if($isEarly) disabled @endif class="w-full py-3.5 rounded-xl font-bold transition-all duration-300 text-lg {{ $isEarly ? 'bg-white/5 text-gray-500 cursor-not-allowed border border-white/10' : 'bg-indigo-500 hover:bg-indigo-600 text-white shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/40 hover:-translate-y-0.5' }}">
                                                @if($isEarly)
                                                    Wait till {{ $bookedStartTime->format('h:i A') }} to Check In
                                                @else
                                                    📍 Check In Now
                                                @endif
                                            </button>
                                        </form>
                                    @else
                                        <button @click="showExtend = true" class="flex-1 bg-white/5 hover:bg-white/10 text-white border border-white/10 hover:border-white/20 py-3.5 rounded-xl font-semibold transition-all duration-300 flex items-center justify-center gap-2">
                                            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            Extend Time
                                        </button>
                                        <button @click="showReceipt = true" class="flex-1 bg-white/5 hover:bg-white/10 text-white border border-white/10 hover:border-white/20 py-3.5 rounded-xl font-semibold transition-all duration-300 flex items-center justify-center gap-2">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            View Receipt
                                        </button>
                                        <form method="POST" action="{{ route('booking.checkout', $activeBooking->id) }}" class="flex-1">
                                            @csrf
                                            <button type="submit" class="w-full bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-400 hover:to-purple-500 text-white py-3.5 rounded-xl font-bold transition-all duration-300 shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/40 hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                                Checkout
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>


                    @else
                    <div class="bg-white/[0.02] border border-white/5 rounded-3xl p-12 shadow-2xl backdrop-blur-xl flex flex-col items-center justify-center min-h-[350px] relative overflow-hidden group">
                        <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                        <div class="w-20 h-20 rounded-2xl bg-white/5 flex items-center justify-center mb-6 border border-white/10 group-hover:scale-110 transition-transform duration-500">
                            <svg class="w-10 h-10 text-gray-500 group-hover:text-indigo-400 transition-colors duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        </div>
                        <h3 class="text-2xl font-bold font-heading text-white mb-2">No Active Bookings</h3>
                        <p class="text-gray-400 mb-8 text-center max-w-sm">You don't have any ongoing parking sessions right now. Ready to park?</p>
                        <a href="{{ route('live-map') }}" class="px-8 py-3.5 bg-indigo-500 hover:bg-indigo-600 text-white rounded-xl font-bold transition-all duration-300 shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/40 hover:-translate-y-0.5 relative z-10">
                            Find Parking
                        </a>
                    </div>
                    @endif

                    <!-- Recent History -->
                    <div class="bg-white/[0.02] border border-white/5 rounded-3xl p-8 shadow-2xl backdrop-blur-xl">
                        <h3 class="text-2xl font-bold font-heading text-white mb-6">Recent History</h3>
                        @if($pastBookings->isEmpty())
                            <p class="text-gray-500 text-center py-8">No completed bookings yet.</p>
                        @else
                        <div class="space-y-4">
                            @foreach($pastBookings as $past)
                            <div @click="selectedPastId = {{ $past->id }}; showPastReceipt = true" class="flex justify-between items-center p-5 bg-black/20 rounded-2xl border border-white/5 cursor-pointer hover:bg-white/5 hover:border-indigo-500/30 transition-all duration-300 group">
                                <div class="flex items-center gap-5">
                                    <div class="w-12 h-12 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-400 group-hover:bg-indigo-500/20 group-hover:scale-110 transition-all duration-300">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                    <div>
                                        <p class="text-white font-semibold text-lg">{{ $past->parkingSlot->parkingLot->name ?? 'Parking' }}</p>
                                        <p class="text-sm text-gray-500 mt-0.5">{{ \Carbon\Carbon::parse($past->start_time)->format('M d, h:i A') }} • <span class="text-gray-400">{{ $past->vehicle_plate ?? 'Guest' }}</span></p>
                                    </div>
                                </div>
                                <div class="text-right flex items-center gap-4">
                                    <div>
                                        <p class="text-white font-bold text-lg">₹{{ number_format($past->total_amount, 0) }}</p>
                                        <p class="text-xs font-semibold uppercase tracking-wider {{ ($past->payment_method ?? 'cash') === 'upi' ? 'text-purple-400' : 'text-emerald-400' }} mt-1">{{ ($past->payment_method ?? 'cash') === 'upi' ? '📱 UPI' : '💵 Cash' }}</p>
                                    </div>
                                    <div class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center group-hover:bg-indigo-500/20 transition-colors">
                                        <svg class="w-4 h-4 text-gray-500 group-hover:text-indigo-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </div>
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
                    <div class="bg-white/[0.02] border border-white/5 rounded-3xl p-8 shadow-2xl backdrop-blur-xl" x-data="{ showAddVehicle: false }">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-2xl font-bold font-heading text-white flex items-center gap-3">
                                <span class="bg-white/10 p-2 rounded-xl text-xl">🚗</span> My Vehicles
                            </h3>
                            <button @click="showAddVehicle = !showAddVehicle" class="text-indigo-400 text-sm hover:text-indigo-300 font-bold uppercase tracking-wider bg-indigo-500/10 hover:bg-indigo-500/20 px-3 py-1.5 rounded-lg transition-colors">
                                + Add
                            </button>
                        </div>

                        <!-- Add Vehicle Form -->
                        <div x-show="showAddVehicle" x-transition class="mb-6 p-5 bg-black/20 rounded-2xl border border-white/5">
                            <form method="POST" action="{{ route('vehicles.store') }}">
                                @csrf
                                <div class="space-y-4">
                                    <input type="text" name="plate_number" required placeholder="Plate Number (e.g. DL 4C AB 1234)" class="w-full bg-[#0B0F19] border border-white/10 rounded-xl p-3 text-white text-sm focus:outline-none focus:border-indigo-500 transition-colors">
                                    <div class="flex gap-3">
                                        <select name="vehicle_type" class="flex-1 bg-[#0B0F19] border border-white/10 rounded-xl p-3 text-white text-sm focus:outline-none focus:border-indigo-500 transition-colors">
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
                    <div class="bg-white/[0.02] border border-white/5 rounded-3xl p-2 shadow-2xl backdrop-blur-xl overflow-hidden h-[300px] relative group">
                        <div class="absolute top-5 left-5 z-20 bg-black/60 backdrop-blur-xl border border-white/10 px-4 py-2 rounded-xl shadow-xl">
                            <h3 class="text-white font-semibold text-sm flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                Navigation to Slot
                            </h3>
                        </div>
                        <div id="mini-map" class="w-full h-full rounded-2xl"></div>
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
        <div x-show="showExtend" class="fixed inset-0 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm" style="display: none; z-index: 99999;" x-transition>
            <div @click.away="showExtend = false" class="bg-[#0F1423] border border-white/10 text-white rounded-3xl p-8 w-full max-w-sm shadow-[0_0_50px_rgba(0,0,0,0.5)] relative">
                <button @click="showExtend = false" class="absolute top-5 right-5 text-gray-500 hover:text-white bg-white/5 hover:bg-white/10 p-2 rounded-full transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
                
                <h3 class="text-2xl font-bold font-heading mb-2">Extend Parking</h3>
                <p class="text-gray-400 text-sm mb-6 flex items-center gap-2">
                    <span class="bg-white/10 px-2 py-1 rounded text-xs font-mono tracking-wide">Rate: ₹{{ $modalPricePerHour }}/hour</span>
                </p>

                <form method="POST" action="{{ route('booking.extend', $activeBooking->id) }}">
                    @csrf
                    <div class="space-y-6">
                        <div>
                            <label class="block text-gray-400 text-xs uppercase tracking-wider font-semibold mb-2">Extend by (hours)</label>
                            <select name="hours" class="w-full bg-black/30 border border-white/10 rounded-xl p-3.5 text-white focus:outline-none focus:border-indigo-500 transition-colors">
                                <option value="1">1 Hour — ₹{{ $modalPricePerHour }}</option>
                                <option value="2">2 Hours — ₹{{ $modalPricePerHour * 2 }}</option>
                                <option value="3">3 Hours — ₹{{ $modalPricePerHour * 3 }}</option>
                                <option value="4">4 Hours — ₹{{ $modalPricePerHour * 4 }}</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-white py-3.5 rounded-xl font-bold transition-all duration-300 shadow-lg shadow-amber-500/20 hover:shadow-amber-500/40 hover:-translate-y-0.5">
                            Confirm Extension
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
                        <span class="font-bold px-2 py-0.5 rounded text-xs {{ ($activeBooking->payment_method ?? 'cash') === 'upi' ? 'bg-purple-100 text-purple-700' : 'bg-emerald-100 text-emerald-700' }}">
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

        <!-- Past Receipt Modals -->
        @if(isset($pastBookings) && $pastBookings->count() > 0)
        @foreach($pastBookings as $past)
        <div x-show="showPastReceipt && selectedPastId === {{ $past->id }}" class="fixed inset-0 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" style="display: none; z-index: 99999;" x-transition>
            <div @click.away="showPastReceipt = false" class="bg-white text-gray-900 rounded-2xl p-8 w-full max-w-sm shadow-2xl relative font-mono">
                <button @click="showPastReceipt = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
                
                <div class="text-center mb-6 border-b-2 border-dashed border-gray-300 pb-6">
                    <h3 class="text-2xl font-black tracking-tight uppercase">Parkwise</h3>
                    <p class="text-xs text-gray-500 mt-1">Parking Receipt</p>
                    <p class="text-xs font-bold mt-2">{{ $past->parkingSlot->parkingLot->name ?? 'Parking Lot' }}</p>
                </div>
                
                <div class="space-y-3 text-sm mb-6 border-b-2 border-dashed border-gray-300 pb-6">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Booking ID</span>
                        <span class="font-bold">#{{ str_pad($past->id, 6, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Date</span>
                        <span class="font-bold">{{ \Carbon\Carbon::parse($past->start_time)->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Time</span>
                        <span class="font-bold">{{ \Carbon\Carbon::parse($past->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($past->end_time)->format('h:i A') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Slot</span>
                        <span class="font-bold">{{ $past->parkingSlot->slot_number ?? 'Any' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Vehicle</span>
                        <span class="font-bold">{{ $past->vehicle_plate ?? 'Guest Vehicle' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Payment</span>
                        <span class="font-bold px-2 py-0.5 rounded text-xs {{ ($past->payment_method ?? 'cash') === 'upi' ? 'bg-purple-100 text-purple-700' : 'bg-emerald-100 text-emerald-700' }}">
                            {{ ($past->payment_method ?? 'cash') === 'upi' ? '📱 UPI Paid' : '💵 Cash' }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Status</span>
                        <span class="font-bold text-green-600">✅ Completed</span>
                    </div>
                </div>
                
                <div class="flex justify-between items-center text-xl font-black">
                    <span>TOTAL</span>
                    <span>₹{{ number_format($past->total_amount, 2) }}</span>
                </div>
                
                <div class="mt-8 text-center text-xs text-gray-500">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=PARKWISE-BOOKING-{{ $past->id }}" alt="QR Code" class="mx-auto w-24 h-24 mb-4">
                    <p>Thank you for using Parkwise!</p>
                    <p>Drive safe.</p>
                </div>
            </div>
        </div>
        @endforeach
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

