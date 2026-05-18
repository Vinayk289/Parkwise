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
                
                <!-- Payment Info Settings -->
                <div class="lg:col-span-1">
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-6 shadow-xl backdrop-blur-md">
                        <h3 class="text-xl font-bold text-white mb-4">Payment Settings</h3>
                        <form method="POST" action="{{ route('vendor.update-payment-info') }}">
                            @csrf
                            <div class="mb-4">
                                <label class="block text-gray-400 text-sm mb-2">UPI ID</label>
                                <input type="text" name="upi_id" value="{{ $user->upi_id }}" class="w-full bg-[#0B0F19] border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-indigo-500" placeholder="e.g. yourname@upi">
                            </div>
                            <div class="mb-6">
                                <label class="block text-gray-400 text-sm mb-2">QR Code Value / Link</label>
                                <input type="text" name="qr_code_image" value="{{ $user->qr_code_image }}" class="w-full bg-[#0B0F19] border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-indigo-500" placeholder="upi://pay?pa=yourname@upi&pn=YourName">
                                <p class="text-xs text-gray-500 mt-1">Provide UPI URI to generate QR code</p>
                            </div>
                                <div class="mb-6">
                                    <label class="block text-gray-400 text-sm mb-2">Aadhar Number</label>
                                    <input type="text" name="aadhar_number" value="{{ $user->aadhar_number }}" class="w-full bg-[#0B0F19] border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-indigo-500" placeholder="12-digit Aadhar Number">
                                    <p class="text-xs text-gray-500 mt-1">For vendor verification</p>
                                </div>
                                <div class="mb-6">
                                    <label class="block text-gray-400 text-sm mb-2">Accepted Payment Methods</label>
                                    <div class="flex gap-4">
                                        <label class="flex items-center gap-2 cursor-pointer text-gray-300 bg-[#0B0F19] border border-white/10 rounded-xl p-3 flex-1">
                                            <input type="radio" name="accepted_payments" value="cash" {{ ($user->accepted_payments ?? 'cash') === 'cash' ? 'checked' : '' }} class="text-indigo-500 focus:ring-indigo-500">
                                            💵 Cash Only
                                        </label>
                                        <label class="flex items-center gap-2 cursor-pointer text-gray-300 bg-[#0B0F19] border border-white/10 rounded-xl p-3 flex-1">
                                            <input type="radio" name="accepted_payments" value="cash_upi" {{ ($user->accepted_payments ?? 'cash') === 'cash_upi' ? 'checked' : '' }} class="text-indigo-500 focus:ring-indigo-500">
                                            💵 Cash + 📱 UPI
                                        </label>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">Choose which payment methods users can see</p>
                                </div>
                                <button type="submit" class="w-full bg-indigo-500 hover:bg-indigo-600 text-white py-3 rounded-xl font-bold transition-colors">
                                    Save Settings
                                </button>
                            </form>
                        </div>
                    </div>

                <!-- Bookings List -->
                <div class="lg:col-span-2">
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-6 shadow-xl backdrop-blur-md">
                        <h3 class="text-xl font-bold text-white mb-6">Recent Bookings</h3>
                        
                        @if($bookings->isEmpty())
                            <p class="text-gray-400 text-center py-8">No bookings found for your parking lots.</p>
                        @else
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="border-b border-white/10 text-gray-400 text-sm">
                                            <th class="pb-3 font-medium">User</th>
                                            <th class="pb-3 font-medium">Parking Lot</th>
                                            <th class="pb-3 font-medium">Slot</th>
                                            <th class="pb-3 font-medium">Time Slot</th>
                                            <th class="pb-3 font-medium">Amount</th>
                                            <th class="pb-3 font-medium">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-sm">
                                        @foreach($bookings as $booking)
                                        <tr class="border-b border-white/5">
                                            <td class="py-4 text-white">{{ $booking->user->name ?? 'Unknown' }}</td>
                                            <td class="py-4 text-gray-300">{{ $booking->parkingSlot->parkingLot->name ?? 'N/A' }}</td>
                                            <td class="py-4 text-indigo-400 font-bold">{{ $booking->parkingSlot->slot_number ?? 'N/A' }}</td>
                                            <td class="py-4 text-gray-300">
                                                {{ \Carbon\Carbon::parse($booking->start_time)->format('h:i A') }} - 
                                                {{ \Carbon\Carbon::parse($booking->end_time)->format('h:i A') }}
                                            </td>
                                            <td class="py-4 text-white">₹{{ $booking->total_amount }}</td>
                                            <td class="py-4">
                                                <span class="px-2 py-1 rounded text-xs {{ $booking->status == 'Active' ? 'bg-green-500/20 text-green-400' : 'bg-gray-500/20 text-gray-400' }}">
                                                    {{ $booking->status }}
                                                </span>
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
            <div class="mt-8">
                <div class="bg-white/5 border border-white/10 rounded-2xl p-6 shadow-xl backdrop-blur-md">
                    <h3 class="text-xl font-bold text-white mb-2">Add New Parking Slot</h3>
                    <p class="text-gray-400 text-sm mb-6">Search your area → map zooms → tap to pin → fill details → done!</p>

                    <form method="POST" action="{{ route('vendor.store-parking-lot') }}" id="addParkingForm">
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
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                                    <div>
                                        <label class="block text-gray-400 text-sm mb-1">City *</label>
                                        <input type="text" name="city" id="city_input" required class="w-full bg-[#0B0F19] border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-indigo-500">
                                    </div>
                                    <div>
                                        <label class="block text-gray-400 text-sm mb-1">Area *</label>
                                        <input type="text" name="area" id="area_input" required class="w-full bg-[#0B0F19] border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-indigo-500">
                                    </div>
                                    <div>
                                        <label class="block text-gray-400 text-sm mb-1">Total Slots *</label>
                                        <input type="number" name="total_slots" min="1" value="10" required class="w-full bg-[#0B0F19] border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-indigo-500">
                                    </div>
                                    <div>
                                        <label class="block text-gray-400 text-sm mb-1">Price/Hr (₹) *</label>
                                        <input type="number" name="price_per_hour" min="0" value="40" required class="w-full bg-[#0B0F19] border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-indigo-500">
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-4">
                                    <div>
                                        <label class="block text-gray-400 text-sm mb-1">Type</label>
                                        <select name="type" required class="w-full bg-[#0B0F19] border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-indigo-500">
                                            <option value="MCD">MCD</option>
                                            <option value="Private" selected>Private</option>
                                            <option value="Residential">Residential</option>
                                        </select>
                                    </div>
                                    <label class="flex items-center gap-2 cursor-pointer text-gray-300 pt-6">
                                        <input type="checkbox" name="is_covered" value="1" class="rounded border-white/10 bg-[#0B0F19] text-indigo-500 focus:ring-indigo-500">
                                        Covered Parking
                                    </label>
                                    <label class="flex items-center gap-2 cursor-pointer text-gray-300 pt-6">
                                        <input type="checkbox" name="has_ev_charging" value="1" class="rounded border-white/10 bg-[#0B0F19] text-indigo-500 focus:ring-indigo-500">
                                        EV Charging
                                    </label>
                                </div>
                                <div class="flex justify-end mt-6">
                                    <button type="submit" class="bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-400 hover:to-purple-500 text-white px-10 py-3 rounded-xl font-bold transition-all shadow-lg shadow-indigo-500/30 text-base">
                                        ✅ Create Parking Slot
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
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
