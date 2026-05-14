<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-[#05080f] min-h-screen text-white">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="glass-card border border-white/5 rounded-xl p-6 relative overflow-hidden group hover:border-indigo-500/30 transition-all">
                    <div class="absolute -right-6 -top-6 w-24 h-24 bg-indigo-500/10 rounded-full blur-xl group-hover:bg-indigo-500/20 transition-all"></div>
                    <div class="text-gray-400 text-sm font-medium mb-1 relative z-10">Total Revenue Today</div>
                    <div class="text-3xl font-bold text-white relative z-10">₹24,500</div>
                    <div class="text-xs text-emerald-400 mt-2 relative z-10 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        +15% from yesterday
                    </div>
                </div>
                <div class="glass-card border border-white/5 rounded-xl p-6 relative overflow-hidden group hover:border-emerald-500/30 transition-all">
                    <div class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-500/10 rounded-full blur-xl group-hover:bg-emerald-500/20 transition-all"></div>
                    <div class="text-gray-400 text-sm font-medium mb-1 relative z-10">Active Bookings</div>
                    <div class="text-3xl font-bold text-white relative z-10">142</div>
                    <div class="text-xs text-emerald-400 mt-2 relative z-10 flex items-center gap-1">
                        85% Occupancy Rate
                    </div>
                </div>
                <div class="glass-card border border-white/5 rounded-xl p-6 relative overflow-hidden group hover:border-purple-500/30 transition-all">
                    <div class="absolute -right-6 -top-6 w-24 h-24 bg-purple-500/10 rounded-full blur-xl group-hover:bg-purple-500/20 transition-all"></div>
                    <div class="text-gray-400 text-sm font-medium mb-1 relative z-10">New Users</div>
                    <div class="text-3xl font-bold text-white relative z-10">48</div>
                    <div class="text-xs text-emerald-400 mt-2 relative z-10 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        +5% this week
                    </div>
                </div>
                <div class="glass-card border border-white/5 rounded-xl p-6 relative overflow-hidden group hover:border-orange-500/30 transition-all">
                    <div class="absolute -right-6 -top-6 w-24 h-24 bg-orange-500/10 rounded-full blur-xl group-hover:bg-orange-500/20 transition-all"></div>
                    <div class="text-gray-400 text-sm font-medium mb-1 relative z-10">Total Slots</div>
                    <div class="text-3xl font-bold text-white relative z-10">450</div>
                    <div class="text-xs text-orange-400 mt-2 relative z-10 flex items-center gap-1">
                        12 Requires Maintenance
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Revenue Chart -->
                <div class="lg:col-span-2 glass-card border border-white/5 rounded-xl p-6">
                    <h3 class="text-lg font-bold text-white mb-4">Revenue Overview</h3>
                    <div class="h-72 w-full relative">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>

                <!-- Live Lot Status -->
                <div class="glass-card border border-white/5 rounded-xl p-6 flex flex-col">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-white">Live Status</h3>
                        <a href="{{ route('live-map') }}" class="text-indigo-400 text-sm hover:underline">View Map</a>
                    </div>
                    
                    <div class="space-y-4 flex-grow">
                        <div class="p-4 bg-white/5 rounded-lg border border-white/5">
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-medium">Connaught Place</span>
                                <span class="text-xs text-red-400 bg-red-400/10 px-2 py-1 rounded">Full</span>
                            </div>
                            <div class="w-full bg-gray-700 rounded-full h-1.5 mb-1">
                                <div class="bg-red-500 h-1.5 rounded-full" style="width: 100%"></div>
                            </div>
                            <div class="flex justify-between text-xs text-gray-400">
                                <span>200/200 Occupied</span>
                                <span>₹50/hr</span>
                            </div>
                        </div>

                        <div class="p-4 bg-white/5 rounded-lg border border-white/5">
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-medium">India Gate Surface</span>
                                <span class="text-xs text-yellow-400 bg-yellow-400/10 px-2 py-1 rounded">High Demand</span>
                            </div>
                            <div class="w-full bg-gray-700 rounded-full h-1.5 mb-1">
                                <div class="bg-yellow-500 h-1.5 rounded-full" style="width: 85%"></div>
                            </div>
                            <div class="flex justify-between text-xs text-gray-400">
                                <span>85/100 Occupied</span>
                                <span>₹40/hr (Surge)</span>
                            </div>
                        </div>

                        <div class="p-4 bg-white/5 rounded-lg border border-white/5">
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-medium">Cyber Hub Smart</span>
                                <span class="text-xs text-emerald-400 bg-emerald-400/10 px-2 py-1 rounded">Available</span>
                            </div>
                            <div class="w-full bg-gray-700 rounded-full h-1.5 mb-1">
                                <div class="bg-emerald-500 h-1.5 rounded-full" style="width: 45%"></div>
                            </div>
                            <div class="flex justify-between text-xs text-gray-400">
                                <span>67/150 Occupied</span>
                                <span>₹70/hr</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>

<style>
    .glass-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
    }
</style>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('revenueChart').getContext('2d');
        
        // Gradient fill
        let gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(99, 102, 241, 0.5)'); // Indigo
        gradient.addColorStop(1, 'rgba(99, 102, 241, 0.0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Revenue (₹)',
                    data: [12000, 19000, 15000, 22000, 28000, 35000, 24500],
                    borderColor: '#6366f1',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    pointBackgroundColor: '#0B0F19',
                    pointBorderColor: '#6366f1',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255, 255, 255, 0.05)', drawBorder: false },
                        ticks: { color: '#9ca3af' }
                    },
                    x: {
                        grid: { display: false, drawBorder: false },
                        ticks: { color: '#9ca3af' }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
            }
        });
    });
</script>
