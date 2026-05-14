@extends('layouts.main')

@section('content')
<div class="pt-20 min-h-screen flex flex-col relative" x-data="{ showPaymentModal: false, selectedLot: null, selectedPrice: 0 }" @open-payment.window="showPaymentModal = true; selectedLot = $event.detail.lot; selectedPrice = $event.detail.price">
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
            <div class="space-y-3 mb-6">
                <label class="flex items-center p-3 border border-indigo-500/50 bg-indigo-500/10 rounded-xl cursor-pointer">
                    <input type="radio" name="payment" class="text-indigo-500 focus:ring-indigo-500 bg-transparent border-gray-500" checked>
                    <span class="ml-3 text-white font-medium flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        Credit / Debit Card
                    </span>
                </label>
                <label class="flex items-center p-3 border border-white/10 hover:bg-white/5 rounded-xl cursor-pointer transition-colors">
                    <input type="radio" name="payment" class="text-indigo-500 focus:ring-indigo-500 bg-transparent border-gray-500">
                    <span class="ml-3 text-white font-medium flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        UPI / QR Code
                    </span>
                </label>
            </div>

            <form method="POST" action="{{ route('book.store') }}">
                @csrf
                <input type="hidden" name="slot_id" :value="'Any - ' + selectedLot">
                <input type="hidden" name="amount" :value="selectedPrice + 5">
                <button type="submit" class="w-full bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-400 hover:to-purple-500 text-white py-3.5 rounded-xl font-bold shadow-lg shadow-indigo-500/30 transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Pay Securely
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
    const map = L.map('map').setView([28.6139, 77.2090], 13); // Default Delhi coords

    // Add Dark OSM tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Mock Parking Data
    const parkingLots = [
        { id: 1, name: "Connaught Place Multi-Level", lat: 28.6304, lng: 77.2177, available: 45, total: 200, price: 50, isCovered: true, distance: 2.5 },
        { id: 2, name: "India Gate Surface Parking", lat: 28.6129, lng: 77.2295, available: 5, total: 100, price: 30, isCovered: false, distance: 1.2 },
        { id: 3, name: "Cyber Hub Smart Park", lat: 28.6400, lng: 77.2000, available: 0, total: 150, price: 70, isCovered: true, distance: 5.0 },
    ];

    const parkingListContainer = document.getElementById('parking-list');
    let mapMarkers = [];

    function renderParkingList(lots) {
        // Clear existing markers and list
        parkingListContainer.innerHTML = '';
        mapMarkers.forEach(marker => map.removeLayer(marker));
        mapMarkers = [];

        lots.forEach(lot => {
            // Color coding based on availability
            let color = 'green';
            if(lot.available === 0) color = 'red';
            else if (lot.available < 20) color = 'orange';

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

            const popupContent = `
                <div class="p-2 min-w-[200px]">
                    <h3 class="font-bold text-lg text-white mb-1">${lot.name}</h3>
                    <div class="flex justify-between items-center text-sm text-gray-400 mb-3">
                        <span>${lot.available} / ${lot.total} slots</span>
                        <span class="text-indigo-400 font-semibold">₹${lot.price}/hr</span>
                    </div>
                    <div class="flex gap-2">
                        <button onclick="window.location.href='/live-parking/${lot.id}'" class="flex-1 bg-indigo-500 hover:bg-indigo-600 text-white text-center py-1.5 rounded font-medium transition-colors">View 3D</button>
                        <button onclick="window.dispatchEvent(new CustomEvent('open-payment', { detail: { lot: '${lot.name}', price: ${lot.price} } }))" class="flex-1 bg-white/10 hover:bg-white/20 text-white py-1.5 rounded font-medium transition-colors">Book</button>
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
                    <div class="flex justify-between items-start mb-2">
                        <h4 class="text-sm font-semibold text-white leading-tight pr-2">${lot.name}</h4>
                        ${statusBadge}
                    </div>
                    <div class="flex justify-between items-center text-xs text-gray-400">
                        <span class="flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            ${lot.price}/hr
                        </span>
                        <span>${lot.distance} km away</span>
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

        if (query) {
            filtered = filtered.filter(lot => lot.name.toLowerCase().includes(query));
        }

        if (currentFilter === 'nearest') {
            filtered = [...filtered].sort((a, b) => a.distance - b.distance);
        } else if (currentFilter === 'cheapest') {
            filtered = [...filtered].sort((a, b) => a.price - b.price);
        } else if (currentFilter === 'covered') {
            filtered = filtered.filter(lot => lot.isCovered);
        }

        renderParkingList(filtered);
    }

    searchInput.addEventListener('input', applyFilters);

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
