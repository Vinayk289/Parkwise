@extends('layouts.main')

@section('content')
<!-- Hero Section with 3D Background -->
<div class="relative min-h-screen flex items-center pt-20 overflow-hidden">
    <!-- 3D Canvas Container -->
    <div id="canvas-container" class="absolute inset-0 z-0 pointer-events-none opacity-60"></div>
    
    <!-- Background Gradient Overlay -->
    <div class="absolute inset-0 z-0 bg-gradient-to-b from-transparent via-[#0B0F19]/80 to-[#0B0F19]"></div>

    <!-- Hero Content -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            
            <div class="space-y-8 animate-fade-in-up">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 text-sm font-medium">
                    <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span>
                    Smart Parking Solution
                </div>
                
                <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight text-white leading-tight">
                    Smart Parking,<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400">Lower Cost,</span><br>
                    Better Flow.
                </h1>
                
                <p class="text-xl text-gray-400 max-w-lg leading-relaxed">
                    Find, reserve, and manage parking spaces efficiently while reducing traffic congestion, fuel waste, and parking costs.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('live-map') }}" class="inline-flex justify-center items-center gap-2 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-400 hover:to-purple-500 text-white px-8 py-4 rounded-xl font-bold text-lg shadow-lg shadow-indigo-500/30 transition-all transform hover:-translate-y-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                        </svg>
                        Find Parking
                    </a>
                    <a href="{{ route('live-map') }}" class="inline-flex justify-center items-center gap-2 bg-white/5 hover:bg-white/10 text-white border border-white/10 px-8 py-4 rounded-xl font-bold text-lg backdrop-blur-md transition-all transform hover:-translate-y-1">
                        Book Slot
                    </a>
                </div>
            </div>

            <!-- Floating UI Cards -->
            <div class="relative h-[500px] hidden lg:block">
                <!-- Card 1: Available Slots -->
                <div class="absolute top-10 right-10 w-64 glass-card p-6 rounded-2xl border border-white/10 shadow-2xl backdrop-blur-xl bg-white/5 animate-float transform rotate-3">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 rounded-full bg-emerald-500/20 flex items-center justify-center">
                            <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-400">Available Slots</p>
                            <p class="text-2xl font-bold text-white">124</p>
                        </div>
                    </div>
                    <div class="w-full bg-gray-700/50 rounded-full h-2">
                        <div class="bg-emerald-400 h-2 rounded-full" style="width: 45%"></div>
                    </div>
                </div>

                <!-- Card 2: Cost Saved -->
                <div class="absolute bottom-20 left-10 w-64 glass-card p-6 rounded-2xl border border-white/10 shadow-2xl backdrop-blur-xl bg-white/5 animate-float-delayed transform -rotate-2">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-indigo-500/20 flex items-center justify-center">
                            <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-400">Avg Cost Saved</p>
                            <p class="text-2xl font-bold text-white">35%</p>
                        </div>
                    </div>
                </div>
                
                <!-- Card 3: Traffic Saved -->
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-72 glass-card p-6 rounded-2xl border border-white/10 shadow-2xl backdrop-blur-xl bg-white/5 animate-float-slow z-20">
                    <h3 class="text-white font-semibold mb-2">Live Demand</h3>
                    <div class="h-32 relative flex items-end justify-between gap-2">
                        <!-- Bars -->
                        <div class="w-1/6 bg-indigo-500/40 rounded-t-md h-[40%]"></div>
                        <div class="w-1/6 bg-indigo-500/60 rounded-t-md h-[60%]"></div>
                        <div class="w-1/6 bg-indigo-500/80 rounded-t-md h-[80%]"></div>
                        <div class="w-1/6 bg-gradient-to-t from-indigo-500 to-purple-500 rounded-t-md h-[100%] shadow-[0_0_15px_rgba(99,102,241,0.5)]"></div>
                        <div class="w-1/6 bg-indigo-500/60 rounded-t-md h-[70%]"></div>
                        <div class="w-1/6 bg-indigo-500/40 rounded-t-md h-[50%]"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    @keyframes float {
        0% { transform: translateY(0px) rotate(3deg); }
        50% { transform: translateY(-20px) rotate(3deg); }
        100% { transform: translateY(0px) rotate(3deg); }
    }
    @keyframes float-delayed {
        0% { transform: translateY(0px) rotate(-2deg); }
        50% { transform: translateY(20px) rotate(-2deg); }
        100% { transform: translateY(0px) rotate(-2deg); }
    }
    @keyframes float-slow {
        0% { transform: translate(-50%, -50%) translateY(0px); }
        50% { transform: translate(-50%, -50%) translateY(-15px); }
        100% { transform: translate(-50%, -50%) translateY(0px); }
    }
    .animate-float { animation: float 6s ease-in-out infinite; }
    .animate-float-delayed { animation: float-delayed 7s ease-in-out infinite; }
    .animate-float-slow { animation: float-slow 8s ease-in-out infinite; }
</style>
@endpush

@push('scripts')
<script type="module">
    import * as THREE from 'three';

    // Basic Three.js setup for background
    const container = document.getElementById('canvas-container');
    const scene = new THREE.Scene();
    
    const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
    camera.position.z = 30;
    camera.position.y = 15;
    camera.rotation.x = -0.5;

    const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.setPixelRatio(window.devicePixelRatio);
    container.appendChild(renderer.domElement);

    // Create a simple abstract grid / parking lot vibe
    const gridHelper = new THREE.GridHelper(100, 50, 0x6366f1, 0x4338ca);
    gridHelper.position.y = -5;
    scene.add(gridHelper);

    // Add some moving "cars" (particles/boxes)
    const cars = [];
    const geometry = new THREE.BoxGeometry(1, 0.5, 2);
    const material = new THREE.MeshBasicMaterial({ color: 0xec4899, wireframe: true });
    
    for(let i = 0; i < 20; i++) {
        const mesh = new THREE.Mesh(geometry, material);
        mesh.position.x = (Math.random() - 0.5) * 80;
        mesh.position.z = (Math.random() - 0.5) * 80;
        mesh.position.y = -4.75;
        scene.add(mesh);
        cars.push({
            mesh,
            speed: 0.1 + Math.random() * 0.2,
            direction: Math.random() > 0.5 ? 1 : -1
        });
    }

    // Animation Loop
    function animate() {
        requestAnimationFrame(animate);

        // Move grid to simulate forward movement
        gridHelper.position.z += 0.05;
        if(gridHelper.position.z > 2) {
            gridHelper.position.z = 0;
        }

        cars.forEach(car => {
            car.mesh.position.z += car.speed * car.direction;
            if(car.mesh.position.z > 50) car.mesh.position.z = -50;
            if(car.mesh.position.z < -50) car.mesh.position.z = 50;
        });

        renderer.render(scene, camera);
    }
    animate();

    window.addEventListener('resize', () => {
        camera.aspect = window.innerWidth / window.innerHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(window.innerWidth, window.innerHeight);
    });
</script>
@endpush
