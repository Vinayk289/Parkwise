@extends('layouts.main')

@section('content')
<div class="pt-20 min-h-screen flex flex-col relative" x-data="{ showPaymentModal: false, selectedLot: null, selectedLotId: null, selectedPrice: 0, cashEnabled: true, upiEnabled: false, receiverName: '', lotUpiId: '', qrCodeUrl: '' }" @open-payment.window="showPaymentModal = true; selectedLot = $event.detail.lot; selectedLotId = $event.detail.lotId; selectedPrice = $event.detail.price; cashEnabled = $event.detail.cashEnabled; upiEnabled = $event.detail.upiEnabled; receiverName = $event.detail.receiverName || ''; lotUpiId = $event.detail.upiId || ''; qrCodeUrl = $event.detail.qrCodeUrl || ''">
    <!-- Map Container -->
    <div id="map" class="flex-grow z-0 w-full h-[calc(100vh-80px)]"></div>

    <!-- Overlay Panel -->
    <div class="absolute top-24 left-4 z-10 w-80 max-h-[80vh] flex flex-col gap-4">
        <!-- Search Box -->
        <div class="bg-white/[0.02] border border-white/5 rounded-3xl p-5 shadow-2xl backdrop-blur-xl relative overflow-hidden group">
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            <h2 class="text-white font-bold font-heading mb-4 text-lg">Find Parking</h2>
            <div class="relative">
                <input type="text" id="searchInput" placeholder="Search location..." class="w-full bg-black/20 border border-white/10 rounded-xl px-5 py-3 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors shadow-inner">
                <svg class="absolute right-4 top-3.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            
            <div class="mt-4 flex flex-wrap gap-2 relative z-10">
                <button id="btnNearest" class="filter-btn px-4 py-2 rounded-xl bg-white/5 text-gray-300 text-xs font-semibold uppercase tracking-wider border border-white/10 hover:bg-white/10 hover:border-indigo-500/30 transition-all duration-300" data-filter="nearest">Nearest</button>
                <button id="btnCheapest" class="filter-btn px-4 py-2 rounded-xl bg-white/5 text-gray-300 text-xs font-semibold uppercase tracking-wider border border-white/10 hover:bg-white/10 hover:border-indigo-500/30 transition-all duration-300" data-filter="cheapest">Cheapest</button>
                <button id="btnCovered" class="filter-btn px-4 py-2 rounded-xl bg-white/5 text-gray-300 text-xs font-semibold uppercase tracking-wider border border-white/10 hover:bg-white/10 hover:border-indigo-500/30 transition-all duration-300" data-filter="covered">Covered</button>
            </div>
        </div>

        <!-- Parking List (Scrollable) -->
        <div class="bg-white/[0.02] flex-grow overflow-y-auto rounded-3xl border border-white/5 shadow-2xl backdrop-blur-xl custom-scrollbar">
            <div class="p-3 flex flex-col gap-3" id="parking-list">
                <!-- Items will be injected here via JS -->
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div x-show="showPaymentModal" class="fixed inset-0 z-[1000] flex items-center justify-center p-4 bg-black/80 backdrop-blur-md" style="display: none;" x-transition>
        <div @click.away="showPaymentModal = false" class="bg-[#0F1423] border border-white/10 rounded-3xl p-8 w-full max-w-md shadow-[0_0_50px_rgba(0,0,0,0.5)] relative max-h-[90vh] overflow-y-auto custom-scrollbar">
            <button @click="showPaymentModal = false" class="absolute top-5 right-5 text-gray-500 hover:text-white bg-white/5 hover:bg-white/10 p-2 rounded-full transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            
            <h3 class="text-3xl font-bold font-heading text-white mb-2">Complete Booking</h3>
            <p class="text-gray-400 text-sm mb-8">You are booking a slot at <span x-text="selectedLot" class="font-bold text-indigo-400"></span>.</p>
            
            <div class="bg-black/20 rounded-2xl p-6 mb-6 border border-white/5">
                <div class="flex justify-between items-center mb-3 text-sm">
                    <span class="text-gray-400 font-medium">Parking Fee (1 Hour)</span>
                    <span class="text-white font-bold" x-text="'₹' + selectedPrice"></span>
                </div>
                <div class="flex justify-between items-center mb-3 text-sm">
                    <span class="text-gray-400 font-medium">Convenience Fee</span>
                    <span class="text-white font-bold">₹5</span>
                </div>
                <div class="flex justify-between items-center mt-5 pt-5 border-t border-white/10 font-bold">
                    <span class="text-white text-lg">Total Amount</span>
                    <span class="text-indigo-400 text-2xl font-mono tracking-tight" x-text="'₹' + (selectedPrice + 5)"></span>
                </div>
            </div>

            <!-- Payment Methods Info -->
            <div class="bg-emerald-500/5 border border-emerald-500/20 rounded-2xl p-5 mb-6">
                <div class="flex items-start gap-4">
                    <div class="bg-emerald-500/10 p-3 rounded-xl border border-emerald-500/20">
                        <span class="text-2xl">💵</span>
                    </div>
                    <div class="pt-1">
                        <p class="text-emerald-400 font-bold text-base mb-1">Pay at Checkout</p>
                        <p class="text-sm text-emerald-500/80 leading-relaxed">You can pay using Cash or UPI directly at the parking location after your session.</p>
                    </div>
                </div>
            </div>

                <form id="bookingForm" method="POST" action="{{ route('book.store') }}" class="mt-6">
                    @csrf
                    <input type="hidden" name="parking_lot_id" :value="selectedLotId">
                    <input type="hidden" name="slot_id" value="Any">
                    <input type="hidden" name="amount" :value="selectedPrice + 5">
                    <input type="hidden" name="payment_method" value="cash">
                    
                    <!-- Vehicle Selection -->
                    <div class="mb-5" x-data="{ vehicleChoice: '' }">
                        <label class="block text-gray-400 text-xs uppercase tracking-wider font-semibold mb-2 text-left">Select Vehicle</label>
                        @auth
                            @if(auth()->user()->vehicles && auth()->user()->vehicles->count() > 0)
                                <select name="vehicle_plate" x-model="vehicleChoice" required class="w-full bg-black/30 border border-white/10 rounded-xl p-3.5 text-white focus:outline-none focus:border-indigo-500 transition-colors">
                                    <option value="" disabled selected>Select a registered vehicle</option>
                                    @foreach(auth()->user()->vehicles as $v)
                                        <option value="{{ $v->plate_number }}">{{ $v->vehicle_type === 'Car' ? '🚗' : ($v->vehicle_type === 'Bike' ? '🏍️' : '🚙') }} {{ $v->plate_number }}{{ $v->nickname ? ' ('.$v->nickname.')' : '' }}</option>
                                    @endforeach
                                </select>
                            @else
                                <div class="w-full bg-red-500/10 border border-red-500/20 rounded-xl p-4 text-red-400 text-sm">
                                    Please add a registered vehicle in your dashboard before booking.
                                </div>
                            @endif
                        @else
                            <div class="w-full bg-red-500/10 border border-red-500/20 rounded-xl p-4 text-red-400 text-sm">
                                Please <a href="{{ route('login') }}" class="font-bold underline text-indigo-400">login</a> and add a vehicle before booking.
                            </div>
                        @endauth
                        @error('vehicle_plate')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Time Slot Selection -->
                    <div class="mb-8">
                        <label class="block text-gray-400 text-xs uppercase tracking-wider font-semibold mb-2 text-left">Select Time Slot</label>
                        <select name="time_slot" required class="w-full bg-black/30 border border-white/10 rounded-xl p-3.5 text-white focus:outline-none focus:border-indigo-500 transition-colors">
                            <option value="" disabled selected>Select a time slot</option>
                            <option value="Immediate" class="font-bold text-amber-400">⚡ Book Now (Immediate, 1 Hour)</option>
                            <option value="09:00 AM - 10:00 AM">09:00 AM - 10:00 AM</option>
                            <option value="10:00 AM - 11:00 AM">10:00 AM - 11:00 AM</option>
                            <option value="11:00 AM - 12:00 PM">11:00 AM - 12:00 PM</option>
                            <option value="12:00 PM - 01:00 PM">12:00 PM - 01:00 PM</option>
                            <option value="01:00 PM - 02:00 PM">01:00 PM - 02:00 PM</option>
                            <option value="02:00 PM - 03:00 PM">02:00 PM - 03:00 PM</option>
                            <option value="03:00 PM - 04:00 PM">03:00 PM - 04:00 PM</option>
                            <option value="04:00 PM - 05:00 PM">04:00 PM - 05:00 PM</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full py-4 rounded-xl font-bold transition-all duration-300 shadow-lg flex items-center justify-center gap-2 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white shadow-emerald-500/25 hover:shadow-emerald-500/40 hover:-translate-y-0.5 text-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Confirm Booking
                    </button>
                </form>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div x-data="{ show: true }" x-show="show" class="fixed inset-0 z-[2000] flex items-center justify-center p-4 bg-black/80 backdrop-blur-md" x-transition>
        <div class="bg-[#0F1423] border border-emerald-500/20 rounded-3xl p-10 w-full max-w-md shadow-[0_0_50px_rgba(16,185,129,0.2)] relative text-center">
            <div class="w-20 h-20 bg-emerald-500/10 border border-emerald-500/20 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner relative">
                <div class="absolute inset-0 rounded-full bg-emerald-500/20 animate-ping opacity-50"></div>
                <span class="text-4xl">✅</span>
            </div>
            <h3 class="text-3xl font-bold font-heading text-white mb-3">Booking Confirmed!</h3>
            <p class="text-gray-400 text-sm mb-8 leading-relaxed">{{ session('success') }}</p>
            <div class="bg-black/20 border border-white/5 rounded-2xl p-5 mb-8">
                <p class="text-emerald-400 font-bold mb-2">Pay at Checkout</p>
                <p class="text-xs text-gray-400">Please pay the amount directly to the parking operator when you check out.</p>
            </div>
            <button @click="show = false" class="w-full bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white py-3.5 rounded-xl font-bold transition-all duration-300 shadow-lg shadow-emerald-500/25 hover:shadow-emerald-500/40 hover:-translate-y-0.5">
                Got it, thanks!
            </button>
        </div>
    </div>
    @endif

</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    /* Dark Theme Map Overrides */
    .leaflet-layer,
    .leaflet-control-zoom-in,
    .leaflet-control-zoom-out,
    .leaflet-control-attribution {
        filter: invert(100%) hue-rotate(180deg) brightness(95%) contrast(90%);
    }
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 10px; }
    
    /* Custom Popup Styles */
    .leaflet-popup-content-wrapper {
        background: #0B0F19 !important;
        color: white !important;
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 12px;
    }
    .leaflet-popup-tip {
        background: #0B0F19 !important;
    }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Initialize map
    const map = L.map('map').setView([28.6139, 77.2090], 12); // Default Delhi coords

    // Add Dark OSM tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // ──────────────────────────────────────────────────────
    // PARKING DATA — fetched from Laravel backend (SQLite DB)
    // Controller: HomeController@liveMap passes $parkingLots
    // ──────────────────────────────────────────────────────
    let parkingLots = @json($parkingLots);

    // ── Live Polling: fetch updated data every 5 seconds ──
    // This is how the map stays "live" without page reload.
    // When a vendor marks a car entering/leaving, the next poll picks it up.
    setInterval(async () => {
        try {
            const response = await fetch('/api/parking-lots');
            const freshData = await response.json();
            parkingLots = freshData;
            applyFilters(); // re-render with new data
        } catch (err) {
            console.error('Polling error:', err);
        }
    }, 5000); // poll every 5 seconds

    // ── User location tracking (for "Nearest" filter) ──
    let userLat = null;
    let userLng = null;

    // Haversine formula: calculates distance between two GPS coordinates in km
    function haversineDistance(lat1, lon1, lat2, lon2) {
        const R = 6371; // Earth's radius in km
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return R * c;
    }

    const parkingListContainer = document.getElementById('parking-list');
    let mapMarkers = [];

    function renderParkingList(lots) {
        // Clear existing markers and list
        parkingListContainer.innerHTML = '';
        mapMarkers.forEach(marker => map.removeLayer(marker));
        mapMarkers = [];

        lots.forEach(lot => {
            // Skip invalid coordinates
            if (!lot.lat || !lot.lng || isNaN(lot.lat) || isNaN(lot.lng)) {
                return;
            }

            // Color coding based on availability percentage
            const availPct = (lot.available / lot.total) * 100;
            let color = 'green';
            if(lot.available === 0) color = 'red';
            else if (availPct < 20) color = 'orange';

            // Custom Marker Icon
            const markerHtml = `
                <div class="relative w-8 h-8">
                    <div class="absolute inset-0 bg-${color}-500 rounded-full animate-ping opacity-20"></div>
                    <div class="relative w-full h-full bg-[#0B0F19] border-2 border-${color}-500 rounded-full flex items-center justify-center shadow-lg">
                        <svg class="w-4 h-4 text-${color}-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                    </div>
                </div>
            `;
            
            const customIcon = L.divIcon({
                html: markerHtml,
                className: 'custom-div-icon',
                iconSize: [32, 32],
                iconAnchor: [16, 32]
            });

            // Type badge color
            const typeBadge = lot.type === 'MCD' 
                ? '<span class="px-1.5 py-0.5 bg-blue-500/20 text-blue-400 text-[10px] rounded border border-blue-500/30">MCD</span>'
                : lot.type === 'Private'
                    ? '<span class="px-1.5 py-0.5 bg-purple-500/20 text-purple-400 text-[10px] rounded border border-purple-500/30">Private</span>'
                    : '<span class="px-1.5 py-0.5 bg-teal-500/20 text-teal-400 text-[10px] rounded border border-teal-500/30">Residential</span>';

            // EV charging indicator
            const evBadge = lot.hasEvCharging 
                ? '<span class="text-green-400 text-xs flex items-center gap-0.5">⚡ EV</span>' 
                : '';

            let slotsDisplay = '';
            if (lot.carsEnabled && lot.bikesEnabled) {
                slotsDisplay = `🚗 Cars: ${lot.availableCars} | 🏍️ Bikes: ${lot.availableBikes}`;
            } else if (lot.carsEnabled) {
                slotsDisplay = `🚗 Cars Available: ${lot.availableCars}`;
            } else if (lot.bikesEnabled) {
                slotsDisplay = `🏍️ Bikes Available: ${lot.availableBikes}`;
            }

            const popupContent = `
                <div class="p-2 min-w-[220px]">
                    <div class="flex items-center gap-2 mb-1">
                        <h3 class="font-bold text-lg text-white">${lot.name}</h3>
                    </div>
                    <p class="text-gray-500 text-xs mb-2">${lot.address}</p>
                    <div class="flex items-center gap-2 mb-2">
                        ${typeBadge} ${evBadge}
                        ${lot.isCovered ? '<span class="text-gray-400 text-xs">🏢 Covered</span>' : '<span class="text-gray-400 text-xs">☀️ Open-air</span>'}
                    </div>
                    <div class="flex justify-between items-center text-sm text-gray-400 mb-2">
                        <span>${slotsDisplay}</span>
                        <span class="text-indigo-400 font-semibold">₹${lot.price}/hr</span>
                    </div>
                    <div class="text-xs text-gray-500 mb-3">🕐 ${lot.operatingHours}</div>
                    <div class="flex gap-2">
                        <button onclick="window.dispatchEvent(new CustomEvent('open-payment', { detail: { lot: '${lot.name}', price: ${lot.price}, lotId: '${lot.id}', cashEnabled: ${lot.cashEnabled || true}, upiEnabled: ${lot.upiEnabled || false}, receiverName: '${(lot.receiverName || '').replace(/'/g, '')}', upiId: '${lot.upiId || ''}', qrCodeUrl: '${lot.qrCodeUrl || ''}' } }))" class="flex-1 bg-indigo-500 hover:bg-indigo-600 text-white py-2 rounded font-medium transition-colors">Book Slot</button>
                    </div>
                </div>
            `;

            const marker = L.marker([lot.lat, lot.lng], {icon: customIcon}).addTo(map);
            marker.bindPopup(popupContent);
            mapMarkers.push(marker);

            // Add to List
            let totalAvail = 0;
            if (lot.carsEnabled) totalAvail += lot.availableCars;
            if (lot.bikesEnabled) totalAvail += lot.availableBikes;

            const statusBadge = totalAvail === 0 
                ? '<span class="px-2 py-0.5 bg-red-500/20 text-red-400 text-xs rounded border border-red-500/30">Full</span>'
                : `<span class="px-2 py-0.5 bg-green-500/20 text-green-400 text-xs rounded border border-green-500/30">${totalAvail} Left</span>`;
            // Adding a unique ID to each marker to be able to open its popup from outside
            const markerIndex = mapMarkers.length - 1;

            const listItemHtml = `
                <div class="p-3 bg-white/5 border border-white/5 rounded-lg hover:bg-white/10 transition-colors cursor-pointer" onclick="map.setView([${lot.lat}, ${lot.lng}], 16); mapMarkers[${markerIndex}].openPopup();">
                    <div class="flex justify-between items-start mb-1.5">
                        <h4 class="text-sm font-semibold text-white leading-tight pr-2">${lot.name}</h4>
                        ${statusBadge}
                    </div>
                    <div class="flex items-center gap-1.5 mb-2">
                        ${typeBadge}
                        <span class="text-gray-500 text-xs">${lot.area}, ${lot.city}</span>
                    </div>
                    <div class="flex justify-between items-center text-xs text-gray-400">
                        <span class="flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            ₹${lot.price}/hr 
                        </span>
                        <span>${lot.operatingHours}</span>
                    </div>
                </div>
            `;
            parkingListContainer.insertAdjacentHTML('beforeend', listItemHtml);
        });
    }

    // Initial render
    renderParkingList(parkingLots);

    // Filter Logic
    const searchInput = document.getElementById('searchInput');
    const filterBtns = document.querySelectorAll('.filter-btn');
    let currentFilter = '';

    function applyFilters() {
        let filtered = parkingLots;
        const query = searchInput.value.toLowerCase();

        // Search by name, area, city, or address
        if (query) {
            filtered = filtered.filter(lot => 
                lot.name.toLowerCase().includes(query) ||
                (lot.area && lot.area.toLowerCase().includes(query)) ||
                (lot.city && lot.city.toLowerCase().includes(query)) ||
                (lot.address && lot.address.toLowerCase().includes(query))
            );
        }

        if (currentFilter === 'nearest' && userLat && userLng) {
            // Sort by distance from user's GPS location using Haversine formula
            filtered = [...filtered].sort((a, b) => {
                const distA = haversineDistance(userLat, userLng, a.lat, a.lng);
                const distB = haversineDistance(userLat, userLng, b.lat, b.lng);
                return distA - distB;
            });
        } else if (currentFilter === 'cheapest') {
            filtered = [...filtered].sort((a, b) => a.price - b.price);
        } else if (currentFilter === 'covered') {
            filtered = filtered.filter(lot => lot.isCovered);
        }

        renderParkingList(filtered);
    }

    searchInput.addEventListener('input', applyFilters);

    // Add geocoding search for actual locations when pressing Enter
    searchInput.addEventListener('keypress', async (e) => {
        if (e.key === 'Enter') {
            const query = searchInput.value;
            if (!query) return;
            
            try {
                const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`);
                const data = await response.json();
                
                if (data && data.length > 0) {
                    const lat = data[0].lat;
                    const lon = data[0].lon;
                    map.flyTo([lat, lon], 14);
                    
                    // Add a temporary marker for the searched location
                    L.marker([lat, lon]).addTo(map).bindPopup("Searched: " + data[0].display_name).openPopup();
                } else {
                    alert('Location not found. Try searching for a city or area.');
                }
            } catch (error) {
                console.error("Geocoding error: ", error);
            }
        }
    });

    filterBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            const filterType = e.target.dataset.filter;
            
            // Toggle filter
            if (currentFilter === filterType) {
                currentFilter = '';
                e.target.classList.remove('bg-indigo-500/20', 'text-indigo-300', 'border-indigo-500/30');
                e.target.classList.add('bg-white/5', 'text-gray-300', 'border-white/10');
            } else {
                currentFilter = filterType;
                
                // Reset all buttons
                filterBtns.forEach(b => {
                    b.classList.remove('bg-indigo-500/20', 'text-indigo-300', 'border-indigo-500/30');
                    b.classList.add('bg-white/5', 'text-gray-300', 'border-white/10');
                });
                
                // Set active class on clicked
                e.target.classList.remove('bg-white/5', 'text-gray-300', 'border-white/10');
                e.target.classList.add('bg-indigo-500/20', 'text-indigo-300', 'border-indigo-500/30');
            }
            
            applyFilters();
        });
    });

    // Try to get user location
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(position => {
            const { latitude, longitude } = position.coords;
            userLat = latitude;
            userLng = longitude;
            map.setView([latitude, longitude], 13);
            
            // Add user marker
            L.circleMarker([latitude, longitude], {
                radius: 8,
                fillColor: "#3b82f6",
                color: "#ffffff",
                weight: 2,
                opacity: 1,
                fillOpacity: 0.8
            }).addTo(map).bindPopup("You are here");
        });
    }
</script>
@endpush
