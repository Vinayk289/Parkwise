@extends('layouts.main')

@section('content')
<div class="pt-20 min-h-screen flex flex-col relative" x-data="{ showPaymentModal: false, selectedLot: null, selectedLotId: null, selectedPrice: 0, acceptedPayments: 'cash', vendorUpi: '' }" @open-payment.window="showPaymentModal = true; selectedLot = $event.detail.lot; selectedLotId = $event.detail.lotId; selectedPrice = $event.detail.price; acceptedPayments = $event.detail.acceptedPayments || 'cash'; vendorUpi = $event.detail.vendorUpi || '9540025777@pthdfc'">
    <!-- Map Container -->
    <div id="map" class="flex-grow z-0 w-full h-[calc(100vh-80px)]"></div>

    <!-- Overlay Panel -->
    <div class="absolute top-24 left-4 z-10 w-80 max-h-[80vh] flex flex-col gap-4">
        <!-- Search Box -->
        <div class="glass-card p-4 rounded-xl border border-white/10 shadow-2xl backdrop-blur-xl bg-[#0B0F19]/80">
            <h2 class="text-white font-semibold mb-3">Find Parking</h2>
            <div class="relative">
                <input type="text" id="searchInput" placeholder="Search location..." class="w-full bg-white/5 border border-white/10 rounded-lg px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors">
                <svg class="absolute right-3 top-2.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            
            <div class="mt-4 flex flex-wrap gap-2">
                <button id="btnNearest" class="filter-btn px-3 py-1.5 rounded-lg bg-white/5 text-gray-300 text-xs font-medium border border-white/10 hover:bg-white/10 transition-colors" data-filter="nearest">Nearest</button>
                <button id="btnCheapest" class="filter-btn px-3 py-1.5 rounded-lg bg-white/5 text-gray-300 text-xs font-medium border border-white/10 hover:bg-white/10 transition-colors" data-filter="cheapest">Cheapest</button>
                <button id="btnCovered" class="filter-btn px-3 py-1.5 rounded-lg bg-white/5 text-gray-300 text-xs font-medium border border-white/10 hover:bg-white/10 transition-colors" data-filter="covered">Covered</button>
            </div>
        </div>

        <!-- Parking List (Scrollable) -->
        <div class="glass-card flex-grow overflow-y-auto rounded-xl border border-white/10 shadow-2xl backdrop-blur-xl bg-[#0B0F19]/80 custom-scrollbar">
            <div class="p-4 flex flex-col gap-3" id="parking-list">
                <!-- Items will be injected here via JS -->
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div x-show="showPaymentModal" class="fixed inset-0 z-[1000] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" style="display: none;" x-transition>
        <div @click.away="showPaymentModal = false" class="bg-[#0B0F19] border border-white/10 rounded-2xl p-6 w-full max-w-md shadow-2xl relative">
            <button @click="showPaymentModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            
            <h3 class="text-2xl font-bold text-white mb-2">Complete Booking</h3>
            <p class="text-gray-400 text-sm mb-6">You are booking a slot at <span x-text="selectedLot" class="font-semibold text-indigo-400"></span>.</p>
            
            <div class="bg-white/5 rounded-xl p-4 mb-6 border border-white/10">
                <div class="flex justify-between items-center mb-2 text-sm">
                    <span class="text-gray-400">Parking Fee (1 Hour)</span>
                    <span class="text-white" x-text="'₹' + selectedPrice"></span>
                </div>
                <div class="flex justify-between items-center mb-2 text-sm">
                    <span class="text-gray-400">Convenience Fee</span>
                    <span class="text-white">₹5</span>
                </div>
                <div class="flex justify-between items-center mt-4 pt-4 border-t border-white/10 font-bold">
                    <span class="text-white">Total Amount</span>
                    <span class="text-indigo-400 text-xl" x-text="'₹' + (selectedPrice + 5)"></span>
                </div>
            </div>

            <!-- Payment Methods -->
            <div class="space-y-3 mb-6" x-data="{ paymentMethod: 'cash' }">
                <!-- Cash always shown -->
                <label class="flex items-center p-3 border border-white/10 hover:bg-white/5 rounded-xl cursor-pointer transition-colors" :class="{ 'border-indigo-500/50 bg-indigo-500/10': paymentMethod === 'cash' }">
                    <input type="radio" name="payment_select" value="cash" x-model="paymentMethod" class="text-indigo-500 focus:ring-indigo-500 bg-transparent border-gray-500">
                    <span class="ml-3 text-white font-medium flex items-center gap-2">
                        💵 Cash on Arrival
                    </span>
                </label>

                <!-- UPI only shown if vendor accepts it -->
                <template x-if="acceptedPayments === 'cash_upi'">
                    <label class="flex flex-col p-3 border border-white/10 rounded-xl cursor-pointer transition-colors" :class="{ 'border-indigo-500/50 bg-indigo-500/10': paymentMethod === 'upi' }">
                        <div class="flex items-center">
                            <input type="radio" name="payment_select" value="upi" x-model="paymentMethod" class="text-indigo-500 focus:ring-indigo-500 bg-transparent border-gray-500">
                            <span class="ml-3 text-white font-medium flex items-center gap-2">
                                📱 UPI / QR Code
                            </span>
                        </div>
                        <div x-show="paymentMethod === 'upi'" class="mt-4 p-4 bg-black/30 rounded-xl border border-white/5 text-center" x-transition>
                            <p class="text-sm text-gray-400 mb-3">Pay directly to vendor:</p>
                            <p class="text-white font-bold text-lg tracking-wide" x-text="vendorUpi"></p>
                            <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=upi://pay?pa=' + vendorUpi" class="mx-auto mt-3 w-28 h-28 rounded-lg bg-white p-1">
                        </div>
                    </label>
                </template>

                <form method="POST" action="{{ route('book.store') }}" class="mt-6">
                    @csrf
                    <input type="hidden" name="parking_lot_id" :value="selectedLotId">
                    <input type="hidden" name="slot_id" value="Any">
                    <input type="hidden" name="amount" :value="selectedPrice + 5">
                    <input type="hidden" name="payment_method" :value="paymentMethod">
                    
                    <!-- Vehicle Selection -->
                    <div class="mb-4" x-data="{ vehicleChoice: 'guest' }">
                        <label class="block text-gray-400 text-sm mb-2 text-left">Select Vehicle</label>
                        <select name="vehicle_plate" x-model="vehicleChoice" class="w-full bg-[#0B0F19] border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-indigo-500">
                            <option value="guest">🚗 Guest / Random Vehicle</option>
                            @auth
                                @foreach(auth()->user()->vehicles ?? [] as $v)
                                    <option value="{{ $v->plate_number }}">{{ $v->vehicle_type === 'Car' ? '🚗' : ($v->vehicle_type === 'Bike' ? '🏍️' : '🚙') }} {{ $v->plate_number }}{{ $v->nickname ? ' ('.$v->nickname.')' : '' }}</option>
                                @endforeach
                            @endauth
                            <option value="__manual__">✏️ Enter plate manually</option>
                        </select>
                        <div x-show="vehicleChoice === '__manual__'" class="mt-2" x-transition>
                            <input type="text" name="vehicle_plate_manual" placeholder="Enter plate number..." class="w-full bg-[#0B0F19] border border-white/10 rounded-xl p-3 text-white text-sm focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>

                    <!-- Time Slot Selection -->
                    <div class="mb-6">
                        <label class="block text-gray-400 text-sm mb-2 text-left">Select Time Slot</label>
                        <select name="time_slot" required class="w-full bg-[#0B0F19] border border-white/10 rounded-xl p-3 text-white focus:outline-none focus:border-indigo-500">
                            <option value="" disabled selected>Select a time slot</option>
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

                    <button type="submit" class="w-full bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-400 hover:to-purple-500 text-white py-3.5 rounded-xl font-bold shadow-lg shadow-indigo-500/30 transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Confirm Booking
                    </button>
                </form>
            </div>
    </div>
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
                        <span>${lot.available} / ${lot.total} slots</span>
                        <span class="text-indigo-400 font-semibold">₹${lot.price}/hr</span>
                    </div>
                    <div class="text-xs text-gray-500 mb-3">🕐 ${lot.operatingHours}</div>
                    <div class="flex gap-2">
                        <button onclick="window.dispatchEvent(new CustomEvent('open-payment', { detail: { lot: '${lot.name}', price: ${lot.price}, lotId: '${lot.id}', acceptedPayments: '${lot.acceptedPayments || 'cash'}', vendorUpi: '${lot.vendorUpi || '9540025777@pthdfc'}' } }))" class="flex-1 bg-indigo-500 hover:bg-indigo-600 text-white py-2 rounded font-medium transition-colors">Book Slot</button>
                    </div>
                </div>
            `;

            const marker = L.marker([lot.lat, lot.lng], {icon: customIcon}).addTo(map);
            marker.bindPopup(popupContent);
            mapMarkers.push(marker);

            // Add to List
            const statusBadge = lot.available === 0 
                ? '<span class="px-2 py-0.5 bg-red-500/20 text-red-400 text-xs rounded border border-red-500/30">Full</span>'
                : `<span class="px-2 py-0.5 bg-green-500/20 text-green-400 text-xs rounded border border-green-500/30">${lot.available} Left</span>`;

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
