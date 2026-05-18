@extends('layouts.main')

@section('content')
<div class="pt-20 min-h-screen flex relative bg-[#05080f]" x-data="{ showPaymentModal: false, selectedSlotId: '', selectedPrice: 50 }">
    
    <!-- 3D Canvas Container -->
    <div id="parking-3d-container" class="flex-grow z-0 h-[calc(100vh-80px)]"></div>

    <!-- Right Panel (Analytics & Selected Slot) -->
    <div class="w-96 bg-[#0B0F19]/90 backdrop-blur-xl border-l border-white/10 p-6 flex flex-col h-[calc(100vh-80px)] overflow-y-auto custom-scrollbar z-10">
        
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-white mb-1">Connaught Place</h2>
            <p class="text-sm text-gray-400">Multi-Level Smart Parking</p>
        </div>

        <!-- Mini Analytics -->
        <div class="grid grid-cols-2 gap-4 mb-8">
            <div class="bg-white/5 border border-white/5 rounded-xl p-4 text-center">
                <p class="text-xs text-gray-400 mb-1">Available</p>
                <p class="text-2xl font-bold text-green-400">12</p>
            </div>
            <div class="bg-white/5 border border-white/5 rounded-xl p-4 text-center">
                <p class="text-xs text-gray-400 mb-1">Occupied</p>
                <p class="text-2xl font-bold text-red-400">48</p>
            </div>
            <div class="bg-white/5 border border-white/5 rounded-xl p-4 text-center col-span-2 flex justify-between items-center">
                <div>
                    <p class="text-xs text-gray-400 mb-1 text-left">Current Rate</p>
                    <p class="text-xl font-bold text-indigo-400">₹50/hr</p>
                </div>
                <div class="px-3 py-1 bg-indigo-500/20 text-indigo-300 text-xs rounded-full border border-indigo-500/30">
                    Normal Hours
                </div>
            </div>
        </div>

        <!-- Selected Slot Details -->
        <div id="slot-details" class="flex-grow hidden flex-col">
            <h3 class="text-white font-semibold mb-4 border-b border-white/10 pb-2">Selected Slot</h3>
            
            <div class="flex items-center gap-4 mb-6">
                <div id="slot-id-badge" class="w-16 h-16 rounded-xl bg-white/10 flex items-center justify-center text-2xl font-bold text-white border border-white/20">
                    A1
                </div>
                <div>
                    <p class="text-sm text-gray-400">Status</p>
                    <p id="slot-status" class="text-lg font-semibold text-green-400">Available</p>
                </div>
            </div>

            <div class="space-y-4 mb-8 text-sm">
                <div class="flex justify-between border-b border-white/5 pb-2">
                    <span class="text-gray-400">Level</span>
                    <span class="text-white font-medium">Ground Floor</span>
                </div>
                <div class="flex justify-between border-b border-white/5 pb-2">
                    <span class="text-gray-400">Type</span>
                    <span class="text-white font-medium">Standard Car</span>
                </div>
                <div class="flex justify-between border-b border-white/5 pb-2">
                    <span class="text-gray-400">Distance from Entry</span>
                    <span class="text-white font-medium">45 meters</span>
                </div>
            </div>

            <div class="mt-auto">
                <button id="book-btn" class="w-full bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-400 hover:to-purple-500 text-white py-4 rounded-xl font-bold text-lg shadow-lg shadow-indigo-500/30 transition-all transform hover:-translate-y-1" onclick="document.dispatchEvent(new CustomEvent('open-payment', { detail: { id: document.getElementById('slot-id-badge').innerText } }))">
                    Book Now for ₹50
                </button>
            </div>
        </div>
        
        <!-- Instruction when no slot selected -->
        <div id="slot-instruction" class="flex-grow flex flex-col items-center justify-center text-center opacity-50">
            <svg class="w-16 h-16 text-white mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"></path></svg>
            <p class="text-white font-medium">Click on a green slot in the 3D map to view details and book.</p>
        </div>

    </div>

    <!-- Payment Modal -->
    <div @open-payment.document="showPaymentModal = true; selectedSlotId = $event.detail.id" x-show="showPaymentModal" class="fixed inset-0 z-[1000] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" style="display: none;" x-transition>
        <div @click.away="showPaymentModal = false" class="bg-[#0B0F19] border border-white/10 rounded-2xl p-6 w-full max-w-md shadow-2xl relative">
            <button @click="showPaymentModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            
            <form method="POST" action="{{ route('book.store') }}">
                @csrf
                <input type="hidden" name="parking_lot_id" value="{{ isset($lot) ? $lot->id : '' }}">
                <input type="hidden" name="slot_id" :value="selectedSlotId">
                <input type="hidden" name="amount" :value="selectedPrice + 5">
                
                <h3 class="text-2xl font-bold text-white mb-2">Complete Booking</h3>
                <p class="text-gray-400 text-sm mb-6">You are booking slot <span x-text="selectedSlotId" class="font-semibold text-indigo-400"></span>.</p>

                <!-- Time Slot Selection -->
                <div class="mb-6">
                    <label class="block text-gray-400 text-sm mb-2">Select Time Slot</label>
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
                <div class="space-y-3 mb-6" x-data="{ paymentMethod: 'upi' }">
                    <label class="flex items-center p-3 border border-white/10 hover:bg-white/5 rounded-xl cursor-pointer transition-colors" :class="{ 'border-indigo-500/50 bg-indigo-500/10': paymentMethod === 'cash' }">
                        <input type="radio" name="payment" value="cash" x-model="paymentMethod" class="text-indigo-500 focus:ring-indigo-500 bg-transparent border-gray-500">
                        <span class="ml-3 text-white font-medium flex items-center gap-2">
                            <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Cash on Arrival
                        </span>
                    </label>
                    <label class="flex flex-col p-3 border border-white/10 rounded-xl cursor-pointer transition-colors" :class="{ 'border-indigo-500/50 bg-indigo-500/10': paymentMethod === 'upi' }">
                        <div class="flex items-center">
                            <input type="radio" name="payment" value="upi" x-model="paymentMethod" class="text-indigo-500 focus:ring-indigo-500 bg-transparent border-gray-500" checked>
                            <span class="ml-3 text-white font-medium flex items-center gap-2">
                                <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                UPI / QR Code
                            </span>
                        </div>
                        <div x-show="paymentMethod === 'upi'" class="mt-4 p-4 bg-black/30 rounded-xl border border-white/5 text-center" x-transition>
                            <p class="text-sm text-gray-400 mb-3">Pay directly to vendor:</p>
                            @if(isset($lot) && $lot->vendor && $lot->vendor->qr_code_image)
                                <div class="bg-white p-2 rounded-xl inline-block mb-2">
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode($lot->vendor->qr_code_image) }}" alt="Vendor QR Code" class="w-32 h-32">
                                </div>
                            @endif
                            
                            @if(isset($lot) && $lot->vendor && $lot->vendor->upi_id)
                                <p class="text-white font-bold text-lg tracking-wide">{{ $lot->vendor->upi_id }}</p>
                            @else
                                <p class="text-white font-bold text-lg tracking-wide">9540025777@pthdfc</p>
                            @endif
                        </div>
                    </label>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-400 hover:to-purple-500 text-white py-3.5 rounded-xl font-bold shadow-lg shadow-indigo-500/30 transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Pay Securely / Book
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script type="module">
    import * as THREE from 'three';
    import { OrbitControls } from 'https://unpkg.com/three@0.160.0/examples/jsm/controls/OrbitControls.js';

    // UI Elements
    const detailsPanel = document.getElementById('slot-details');
    const instructionPanel = document.getElementById('slot-instruction');
    const badgeEl = document.getElementById('slot-id-badge');
    const statusEl = document.getElementById('slot-status');
    const bookBtn = document.getElementById('book-btn');

    // Basic Three.js setup
    const container = document.getElementById('parking-3d-container');
    const scene = new THREE.Scene();
    scene.background = new THREE.Color(0x05080f);
    scene.fog = new THREE.FogExp2(0x05080f, 0.02);
    
    const camera = new THREE.PerspectiveCamera(60, container.clientWidth / container.clientHeight, 0.1, 1000);
    camera.position.set(0, 30, 40);

    const renderer = new THREE.WebGLRenderer({ antialias: true });
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.setPixelRatio(window.devicePixelRatio);
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    container.appendChild(renderer.domElement);

    const controls = new OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.dampingFactor = 0.05;
    controls.maxPolarAngle = Math.PI / 2 - 0.1; // Don't go below ground

    // Lighting
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.4);
    scene.add(ambientLight);

    const dirLight = new THREE.DirectionalLight(0xffffff, 0.8);
    dirLight.position.set(20, 40, 20);
    dirLight.castShadow = true;
    dirLight.shadow.mapSize.width = 2048;
    dirLight.shadow.mapSize.height = 2048;
    scene.add(dirLight);

    // Ground Plane
    const groundGeo = new THREE.PlaneGeometry(100, 100);
    const groundMat = new THREE.MeshStandardMaterial({ 
        color: 0x111827,
        roughness: 0.8,
        metalness: 0.2
    });
    const ground = new THREE.Mesh(groundGeo, groundMat);
    ground.rotation.x = -Math.PI / 2;
    ground.receiveShadow = true;
    scene.add(ground);

    // Add Grid Lines to ground
    const gridHelper = new THREE.GridHelper(100, 50, 0x374151, 0x1f2937);
    gridHelper.position.y = 0.01;
    scene.add(gridHelper);

    // Parking Slots Data & Creation
    const slots = [];
    const interactableObjects = [];
    const slotGeo = new THREE.BoxGeometry(4, 0.1, 8);
    
    // Materials based on status
    const mats = {
        'Available': new THREE.MeshStandardMaterial({ color: 0x10b981, emissive: 0x059669, emissiveIntensity: 0.5 }), // Green
        'Reserved': new THREE.MeshStandardMaterial({ color: 0xf59e0b, emissive: 0xd97706, emissiveIntensity: 0.5 }), // Yellow
        'Occupied': new THREE.MeshStandardMaterial({ color: 0xef4444, emissive: 0xdc2626, emissiveIntensity: 0.5 })  // Red
    };

    const outlineMat = new THREE.LineBasicMaterial({ color: 0xffffff, transparent: true, opacity: 0.5 });
    const outlineGeo = new THREE.EdgesGeometry(slotGeo);

    // Create 2 rows of parking slots
    for (let row = 0; row < 2; row++) {
        for (let col = 0; col < 10; col++) {
            const statusType = Math.random() > 0.6 ? 'Occupied' : (Math.random() > 0.8 ? 'Reserved' : 'Available');
            
            const mesh = new THREE.Mesh(slotGeo, mats[statusType].clone());
            mesh.position.set(col * 6 - 27, 0.05, row * 15 - 7.5);
            mesh.receiveShadow = true;
            
            // Add outline
            const outline = new THREE.LineSegments(outlineGeo, outlineMat);
            mesh.add(outline);

            const slotData = {
                id: `A${row * 10 + col + 1}`,
                status: statusType,
                mesh: mesh,
                originalEmissive: mesh.material.emissive.clone()
            };
            
            slots.push(slotData);
            interactableObjects.push(mesh);
            mesh.userData = slotData; // Store ref in mesh
            
            scene.add(mesh);

            // If occupied, add a simple "car" block
            if (statusType === 'Occupied') {
                const carGeo = new THREE.BoxGeometry(3, 2, 6);
                const carMat = new THREE.MeshStandardMaterial({ 
                    color: new THREE.Color().setHSL(Math.random(), 0.8, 0.5),
                    roughness: 0.2,
                    metalness: 0.8
                });
                const car = new THREE.Mesh(carGeo, carMat);
                car.position.set(mesh.position.x, 1, mesh.position.z);
                car.castShadow = true;
                car.receiveShadow = true;
                scene.add(car);
            }
        }
    }

    // Raycaster for interaction
    const raycaster = new THREE.Raycaster();
    const mouse = new THREE.Vector2();
    let hoveredSlot = null;
    let selectedSlot = null;

    container.addEventListener('mousemove', (event) => {
        const rect = container.getBoundingClientRect();
        mouse.x = ((event.clientX - rect.left) / container.clientWidth) * 2 - 1;
        mouse.y = -((event.clientY - rect.top) / container.clientHeight) * 2 + 1;

        raycaster.setFromCamera(mouse, camera);
        const intersects = raycaster.intersectObjects(interactableObjects);

        // Reset previous hover
        if (hoveredSlot && hoveredSlot !== selectedSlot) {
            hoveredSlot.mesh.material.emissiveIntensity = 0.5;
            hoveredSlot.mesh.position.y = 0.05;
        }

        if (intersects.length > 0) {
            container.style.cursor = 'pointer';
            const slot = intersects[0].object.userData;
            if (slot !== selectedSlot) {
                slot.mesh.material.emissiveIntensity = 1.0;
                slot.mesh.position.y = 0.2; // slight hover lift
            }
            hoveredSlot = slot;
        } else {
            container.style.cursor = 'default';
            hoveredSlot = null;
        }
    });

    container.addEventListener('click', (event) => {
        if (hoveredSlot) {
            // Reset previous selection
            if (selectedSlot) {
                selectedSlot.mesh.material.emissiveIntensity = 0.5;
                selectedSlot.mesh.position.y = 0.05;
            }

            selectedSlot = hoveredSlot;
            selectedSlot.mesh.material.emissiveIntensity = 2.0; // Highlight selected
            selectedSlot.mesh.position.y = 0.2;

            // Update UI
            instructionPanel.classList.add('hidden');
            detailsPanel.classList.remove('hidden');
            detailsPanel.classList.add('flex');
            
            badgeEl.innerText = selectedSlot.id;
            statusEl.innerText = selectedSlot.status;
            
            // Colors for status text
            statusEl.className = `text-lg font-semibold ${
                selectedSlot.status === 'Available' ? 'text-green-400' : 
                (selectedSlot.status === 'Reserved' ? 'text-yellow-400' : 'text-red-400')
            }`;

            // Book button state
            if (selectedSlot.status === 'Available') {
                bookBtn.disabled = false;
                bookBtn.className = "w-full bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-400 hover:to-purple-500 text-white py-4 rounded-xl font-bold text-lg shadow-lg shadow-indigo-500/30 transition-all transform hover:-translate-y-1 opacity-100 cursor-pointer";
                bookBtn.innerText = "Book Now for ₹50";
            } else {
                bookBtn.disabled = true;
                bookBtn.className = "w-full bg-gray-600 text-gray-300 py-4 rounded-xl font-bold text-lg opacity-50 cursor-not-allowed";
                bookBtn.innerText = "Slot Unavailable";
            }
        }
    });

    // Animation Loop
    function animate() {
        requestAnimationFrame(animate);
        controls.update();
        renderer.render(scene, camera);
    }
    animate();

    // Handle Resize
    window.addEventListener('resize', () => {
        camera.aspect = container.clientWidth / container.clientHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(container.clientWidth, container.clientHeight);
    });

    // Mock real-time updates (Echo/Pusher placeholder)
    setInterval(() => {
        // Randomly change a slot status
        const randomSlot = slots[Math.floor(Math.random() * slots.length)];
        // Just for visual effect, don't change occupied ones normally, but let's toggle Available/Reserved
        if(randomSlot.status !== 'Occupied' && randomSlot !== selectedSlot) {
            randomSlot.status = randomSlot.status === 'Available' ? 'Reserved' : 'Available';
            randomSlot.mesh.material = mats[randomSlot.status].clone();
            randomSlot.mesh.material.emissiveIntensity = 0.5;
        }
    }, 5000);

</script>
@endpush
