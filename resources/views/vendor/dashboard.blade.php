<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Vendor Dashboard') }}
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

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- My Parking Spaces -->
                <div class="lg:col-span-1">
                    <div class="bg-white/[0.02] border border-white/5 rounded-3xl p-8 shadow-2xl backdrop-blur-xl">
                        <h3 class="text-2xl font-bold font-heading text-white mb-6">My Parking Spaces</h3>
                        @if($parkingLots->isEmpty())
                            <p class="text-gray-400 text-sm">You haven't added any parking spaces yet.</p>
                        @else
                            <div class="space-y-4 max-h-[400px] overflow-y-auto custom-scrollbar">
                                @foreach($parkingLots as $lot)
                                    <div class="p-5 bg-black/20 rounded-2xl border border-white/5 hover:border-indigo-500/30 transition-colors duration-300">
                                        <h4 class="font-bold text-indigo-400 text-lg">{{ $lot->name }}</h4>
                                        <p class="text-sm text-gray-400 mb-3">{{ $lot->address }}</p>
                                        <div class="grid grid-cols-2 gap-2 text-sm text-gray-300">
                                            @if($lot->cars_enabled)
                                                <div class="bg-white/5 px-3 py-1.5 rounded-lg flex items-center justify-between">🚗 <span class="font-bold">{{ $lot->available_car_slots }}/{{ $lot->total_car_slots }}</span></div>
                                            @endif
                                            @if($lot->bikes_enabled)
                                                <div class="bg-white/5 px-3 py-1.5 rounded-lg flex items-center justify-between">🏍️ <span class="font-bold">{{ $lot->available_bike_slots }}/{{ $lot->total_bike_slots }}</span></div>
                                            @endif
                                        </div>
                                        <div class="mt-4 text-right">
                                            <a href="{{ route('dashboard', ['lot_id' => $lot->id]) }}" class="inline-flex items-center gap-2 bg-indigo-500/10 hover:bg-indigo-500/20 text-indigo-400 px-4 py-2 rounded-xl text-sm font-semibold transition-colors duration-300">
                                                View Logs <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Bookings List -->
                <div class="lg:col-span-2">
                    <div class="bg-white/[0.02] border border-white/5 rounded-3xl p-8 shadow-2xl backdrop-blur-xl overflow-x-auto">
                        <div class="flex justify-between items-center mb-8">
                            <h3 class="text-2xl font-bold font-heading text-white">Recent Bookings @if(request('lot_id')) <span class="text-indigo-400 text-sm font-medium ml-2 bg-indigo-500/10 px-3 py-1 rounded-full">(Filtered)</span> @endif</h3>
                            @if(request('lot_id'))
                                <a href="{{ route('dashboard') }}" class="text-sm text-gray-400 hover:text-white transition-colors bg-white/5 hover:bg-white/10 px-4 py-2 rounded-lg font-medium">Clear Filter</a>
                            @endif
                        </div>
                        
                        @if($bookings->isEmpty())
                            <p class="text-gray-500 text-center py-10">No bookings found for your parking lots.</p>
                        @else
                            <div class="overflow-x-auto custom-scrollbar pb-4">
                                <table class="w-full text-left border-collapse min-w-[800px]">
                                    <thead>
                                        <tr class="border-b border-white/5 text-gray-400 text-xs uppercase tracking-wider font-semibold">
                                            <th class="pb-4 pt-2">User/Vehicle</th>
                                            <th class="pb-4 pt-2">Parking Lot</th>
                                            <th class="pb-4 pt-2">Time</th>
                                            <th class="pb-4 pt-2">Payment</th>
                                            <th class="pb-4 pt-2">Status</th>
                                            <th class="pb-4 pt-2 text-right">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-sm">
                                        @foreach($bookings as $booking)
                                        <tr class="border-b border-white/5 hover:bg-white/[0.02] transition-colors duration-200">
                                            <td class="py-5 pr-4">
                                                <div class="text-white font-medium text-base">{{ $booking->user->name ?? 'Unknown' }}</div>
                                                <div class="text-xs text-gray-500 mt-1">{{ $booking->vehicle_plate }}</div>
                                            </td>
                                            <td class="py-5 pr-4">
                                                <div class="text-gray-300 font-medium">{{ $booking->parkingSlot->parkingLot->name ?? 'N/A' }}</div>
                                                <div class="text-xs text-indigo-400 mt-1 font-semibold">Slot {{ $booking->parkingSlot->slot_number ?? 'N/A' }}</div>
                                            </td>
                                            <td class="py-5 pr-4 text-gray-400">
                                                <div class="flex flex-col gap-1">
                                                    <span>{{ \Carbon\Carbon::parse($booking->start_time)->format('M d, h:i A') }}</span>
                                                    <span class="text-xs text-gray-500">to {{ \Carbon\Carbon::parse($booking->end_time)->format('h:i A') }}</span>
                                                </div>
                                            </td>
                                            <td class="py-5 pr-4">
                                                <div class="text-white font-bold text-base">₹{{ $booking->total_amount }}</div>
                                                <div class="text-[10px] font-bold tracking-wider {{ $booking->payment_method === 'upi' ? 'text-purple-400' : 'text-emerald-400' }} mt-1 bg-white/5 inline-block px-2 py-0.5 rounded">
                                                    {{ strtoupper($booking->payment_method) }}
                                                </div>
                                            </td>
                                            <td class="py-5 pr-4">
                                                <span class="px-3 py-1.5 rounded-lg text-[10px] uppercase tracking-wider font-bold inline-flex items-center gap-1.5 {{ $booking->status == 'Active' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : ($booking->status == 'Pending Check-In' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' : ($booking->status == 'Pending Verification' ? 'bg-yellow-500/10 text-yellow-400 border border-yellow-500/20' : ($booking->status == 'Completed' ? 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20' : 'bg-gray-500/10 text-gray-400 border border-gray-500/20'))) }}">
                                                    @if($booking->status == 'Active' || $booking->status == 'Pending Check-In')
                                                        <span class="w-1.5 h-1.5 rounded-full {{ $booking->status == 'Active' ? 'bg-emerald-400 animate-pulse' : 'bg-amber-400 animate-pulse' }}"></span>
                                                    @endif
                                                    {{ $booking->status }}
                                                </span>
                                            </td>
                                            <td class="py-5 text-right">
                                                @if($booking->status === 'Pending Check-In')
                                                    <form method="POST" action="{{ route('vendor.checkin', $booking->id) }}" class="inline-block">
                                                        @csrf
                                                        <button type="submit" class="bg-amber-500/10 hover:bg-amber-500/20 text-amber-400 px-4 py-2 rounded-xl border border-amber-500/30 text-xs font-bold uppercase tracking-wider transition-all duration-300 shadow-lg shadow-amber-500/10 hover:-translate-y-0.5">
                                                            Check In
                                                        </button>
                                                    </form>
                                                @elseif($booking->status === 'Active')
                                                    <form method="POST" action="{{ route('vendor.checkout', $booking->id) }}" class="inline-block">
                                                        @csrf
                                                        <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider transition-all duration-300 shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/40 hover:-translate-y-0.5">
                                                            Check Out
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            <!-- Add New Parking Slot -->
            <div class="mt-10">
                <div class="bg-white/[0.02] border border-white/5 rounded-3xl p-8 md:p-10 shadow-2xl backdrop-blur-xl relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-96 h-96 bg-indigo-500/5 rounded-full blur-3xl -mr-32 -mt-32"></div>
                    <div class="relative z-10">
                        <h3 class="text-3xl font-bold font-heading text-white mb-2">Add New Parking Slot</h3>
                        <p class="text-gray-400 text-sm mb-8 flex items-center gap-2">
                            <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Search your area → map zooms → tap to pin → fill details → done!
                        </p>

                    <form method="POST" action="{{ route('vendor.store-parking-lot') }}" id="addParkingForm" enctype="multipart/form-data" x-data="{ carsEnabled: true, bikesEnabled: false, cashEnabled: true, upiEnabled: false }">
                        @csrf
                        <input type="hidden" id="lat_input" name="latitude">
                        <input type="hidden" id="lng_input" name="longitude">

                        <!-- Step 1: Search + Map -->
                        <div class="mb-6">
                            <label class="block text-gray-400 text-sm mb-2">🔍 Search Location</label>
                            <div class="flex gap-2">
                                <input type="text" id="map_search_input" placeholder="Type area name... e.g. Connaught Place, Delhi" class="flex-1 bg-[#0B0F19] border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-indigo-500 text-sm">
                                <button type="button" id="map_search_btn" class="bg-indigo-500 hover:bg-indigo-600 text-white px-6 rounded-xl text-sm font-semibold transition-colors whitespace-nowrap">Search</button>
                            </div>
                        </div>

                        <!-- Map -->
                        <div class="mb-2">
                            <div id="vendor-map" style="height: 350px; width: 100%; z-index: 10; position: relative;" class="rounded-xl border border-white/10"></div>
                        </div>
                        <p class="text-sm font-medium mb-6" id="map-status" style="color: #818cf8;">👆 Search an area above, then click on the map to pin your parking location.</p>

                        <!-- Step 2: Quick Details (shown after pin) -->
                        <div id="details-section" style="display: none;">
                            <div class="border-t border-white/10 pt-6 mt-4">
                                <h4 class="text-lg font-bold text-white mb-4">📝 Parking Details</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <label class="block text-gray-400 text-sm mb-1">Parking Lot Name *</label>
                                        <input type="text" name="name" required class="w-full bg-[#0B0F19] border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-indigo-500" placeholder="e.g. Green Park Parking">
                                    </div>
                                    <div>
                                        <label class="block text-gray-400 text-sm mb-1">Full Address *</label>
                                        <input type="text" name="address" id="address_input" required class="w-full bg-[#0B0F19] border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-indigo-500" placeholder="Auto-filled from map">
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-4">
                                    <div>
                                        <label class="block text-gray-400 text-sm mb-1">City *</label>
                                        <input type="text" name="city" id="city_input" required class="w-full bg-[#0B0F19] border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-indigo-500">
                                    </div>
                                    <div>
                                        <label class="block text-gray-400 text-sm mb-1">Area *</label>
                                        <input type="text" name="area" id="area_input" required class="w-full bg-[#0B0F19] border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-indigo-500">
                                    </div>
                                    <div>
                                        <label class="block text-gray-400 text-sm mb-1">Price/Hr (₹) *</label>
                                        <input type="number" name="price_per_hour" min="0" value="40" required class="w-full bg-[#0B0F19] border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-indigo-500">
                                    </div>
                                </div>

                                <h4 class="text-xl font-bold font-heading text-white mt-10 mb-6 flex items-center gap-2">
                                    <span class="bg-white/10 p-2 rounded-xl text-lg">🚗</span> Vehicle Type Availability
                                </h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                    <div class="bg-black/20 border border-white/5 rounded-2xl p-5 hover:border-indigo-500/30 transition-colors duration-300">
                                        <label class="flex items-center gap-3 cursor-pointer text-white font-medium mb-4">
                                            <input type="checkbox" name="cars_enabled" value="1" x-model="carsEnabled" class="w-5 h-5 rounded border-white/20 bg-black/50 text-indigo-500 focus:ring-indigo-500 focus:ring-offset-0 focus:ring-offset-transparent">
                                            Cars
                                        </label>
                                        <div x-show="carsEnabled" x-transition>
                                            <label class="block text-gray-400 text-xs uppercase tracking-wider font-semibold mb-2">Total Car Slots *</label>
                                            <input type="number" name="total_car_slots" min="1" value="10" :required="carsEnabled" class="w-full bg-[#0B0F19] border border-white/10 rounded-xl p-3.5 text-white focus:outline-none focus:border-indigo-500 transition-colors">
                                        </div>
                                    </div>
                                    <div class="bg-black/20 border border-white/5 rounded-2xl p-5 hover:border-indigo-500/30 transition-colors duration-300">
                                        <label class="flex items-center gap-3 cursor-pointer text-white font-medium mb-4">
                                            <input type="checkbox" name="bikes_enabled" value="1" x-model="bikesEnabled" class="w-5 h-5 rounded border-white/20 bg-black/50 text-indigo-500 focus:ring-indigo-500 focus:ring-offset-0 focus:ring-offset-transparent">
                                            Bikes
                                        </label>
                                        <div x-show="bikesEnabled" x-transition>
                                            <label class="block text-gray-400 text-xs uppercase tracking-wider font-semibold mb-2">Total Bike Slots *</label>
                                            <input type="number" name="total_bike_slots" min="1" value="10" :required="bikesEnabled" class="w-full bg-[#0B0F19] border border-white/10 rounded-xl p-3.5 text-white focus:outline-none focus:border-indigo-500 transition-colors">
                                        </div>
                                    </div>
                                </div>

                                <!-- Payment settings removed completely -->

                                <div class="grid grid-cols-2 md:grid-cols-3 gap-6 mb-6 mt-8">
                                    <div>
                                        <label class="block text-gray-400 text-xs uppercase tracking-wider font-semibold mb-2">Type</label>
                                        <select name="type" required class="w-full bg-[#0B0F19] border border-white/10 rounded-xl p-3.5 text-white focus:outline-none focus:border-indigo-500 transition-colors">
                                            <option value="MCD">MCD</option>
                                            <option value="Private" selected>Private</option>
                                            <option value="Residential">Residential</option>
                                        </select>
                                    </div>
                                    <label class="flex items-center gap-3 cursor-pointer text-gray-300 pt-7 hover:text-white transition-colors">
                                        <input type="checkbox" name="is_covered" value="1" class="w-5 h-5 rounded border-white/20 bg-black/50 text-indigo-500 focus:ring-indigo-500 focus:ring-offset-0 focus:ring-offset-transparent">
                                        Covered Parking
                                    </label>
                                    <label class="flex items-center gap-3 cursor-pointer text-gray-300 pt-7 hover:text-white transition-colors">
                                        <input type="checkbox" name="has_ev_charging" value="1" class="w-5 h-5 rounded border-white/20 bg-black/50 text-indigo-500 focus:ring-indigo-500 focus:ring-offset-0 focus:ring-offset-transparent">
                                        EV Charging
                                    </label>
                                </div>
                                <div class="flex justify-end mt-10">
                                    <button type="submit" class="bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-400 hover:to-purple-500 text-white px-10 py-4 rounded-xl font-bold transition-all duration-300 shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/40 hover:-translate-y-0.5 text-lg flex items-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                        Create Parking Space
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #vendor-map { background: #1a1f2e; }
    </style>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Create map
        var vendorMap = L.map('vendor-map', {
            center: [28.6139, 77.2090],
            zoom: 12,
            zoomControl: true
        });

        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '© OpenStreetMap contributors © CARTO',
            subdomains: 'abcd',
            maxZoom: 20
        }).addTo(vendorMap);

        // Force map to render properly
        setTimeout(function() { vendorMap.invalidateSize(); }, 300);
        setTimeout(function() { vendorMap.invalidateSize(); }, 1000);

        var marker = null;
        var mapStatus = document.getElementById('map-status');
        var detailsSection = document.getElementById('details-section');

        // Click map to pin location
        vendorMap.on('click', function(e) {
            var lat = e.latlng.lat.toFixed(6);
            var lng = e.latlng.lng.toFixed(6);

            document.getElementById('lat_input').value = lat;
            document.getElementById('lng_input').value = lng;

            if (marker) { vendorMap.removeLayer(marker); }
            marker = L.marker([lat, lng]).addTo(vendorMap);
            marker.bindPopup('<b>📍 Parking Location</b><br>Lat: ' + lat + '<br>Lng: ' + lng).openPopup();

            mapStatus.innerText = '✅ Location pinned! Fill in the details below to create the slot.';
            mapStatus.style.color = '#4ade80';

            // Show the details form
            detailsSection.style.display = 'block';

            // Auto-fill address from reverse geocoding
            fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat=' + lat + '&lon=' + lng)
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (data && data.display_name) {
                        document.getElementById('address_input').value = data.display_name.substring(0, 100);
                        // Try to extract city and area
                        var addr = data.address || {};
                        document.getElementById('city_input').value = addr.city || addr.town || addr.state_district || '';
                        document.getElementById('area_input').value = addr.suburb || addr.neighbourhood || addr.county || '';
                    }
                })
                .catch(function(err) { console.log('Reverse geocode error:', err); });
        });

        // Search button logic
        var searchInput = document.getElementById('map_search_input');
        var searchBtn = document.getElementById('map_search_btn');

        function doSearch() {
            var query = searchInput.value.trim();
            if (!query) { return; }

            mapStatus.innerText = '🔍 Searching...';
            mapStatus.style.color = '#818cf8';

            fetch('https://nominatim.openstreetmap.org/search?format=json&q=' + encodeURIComponent(query))
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (data && data.length > 0) {
                        var lat = parseFloat(data[0].lat);
                        var lon = parseFloat(data[0].lon);
                        vendorMap.flyTo([lat, lon], 16);
                        mapStatus.innerText = '📍 Found: ' + data[0].display_name.substring(0, 50) + '... Now click on map to pin exact spot!';
                        mapStatus.style.color = '#818cf8';
                    } else {
                        mapStatus.innerText = '❌ Location not found. Try a different search.';
                        mapStatus.style.color = '#f87171';
                    }
                })
                .catch(function(err) {
                    console.error('Search error:', err);
                    mapStatus.innerText = '❌ Search failed. Please try again.';
                    mapStatus.style.color = '#f87171';
                });
        }

        searchBtn.addEventListener('click', doSearch);
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                doSearch();
            }
        });
    });
    </script>
</x-app-layout>
