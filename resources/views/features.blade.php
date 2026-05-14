@extends('layouts.main')

@section('content')
<div class="pt-24 pb-16 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-3xl mx-auto mb-16 animate-fade-in-up">
            <h2 class="text-indigo-400 font-semibold tracking-wide uppercase text-sm mb-2">Core Features</h2>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Everything you need for smart parking</h1>
            <p class="text-xl text-gray-400">Our platform provides end-to-end solutions for drivers to find parking and for operators to manage their lots efficiently.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="glass-card p-8 rounded-2xl border border-white/5 hover:border-indigo-500/50 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-2xl hover:shadow-indigo-500/20 bg-white/5 backdrop-blur-sm group">
                <div class="w-14 h-14 rounded-xl bg-indigo-500/10 flex items-center justify-center mb-6 group-hover:bg-indigo-500/20 transition-colors">
                    <svg class="w-7 h-7 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Live GPS Parking Finder</h3>
                <p class="text-gray-400 leading-relaxed">Find nearest available parking lots in real-time using our interactive map. View prices, distance, and live slot availability.</p>
            </div>

            <!-- Feature 2 -->
            <div class="glass-card p-8 rounded-2xl border border-white/5 hover:border-purple-500/50 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-2xl hover:shadow-purple-500/20 bg-white/5 backdrop-blur-sm group">
                <div class="w-14 h-14 rounded-xl bg-purple-500/10 flex items-center justify-center mb-6 group-hover:bg-purple-500/20 transition-colors">
                    <svg class="w-7 h-7 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Real-Time Slot Updates</h3>
                <p class="text-gray-400 leading-relaxed">No more driving around in circles. See exactly which slots are open, reserved, or occupied in 3D visualization before you arrive.</p>
            </div>

            <!-- Feature 3 -->
            <div class="glass-card p-8 rounded-2xl border border-white/5 hover:border-pink-500/50 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-2xl hover:shadow-pink-500/20 bg-white/5 backdrop-blur-sm group">
                <div class="w-14 h-14 rounded-xl bg-pink-500/10 flex items-center justify-center mb-6 group-hover:bg-pink-500/20 transition-colors">
                    <svg class="w-7 h-7 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Smart Reservation</h3>
                <p class="text-gray-400 leading-relaxed">Book your slot in advance from your phone. Secure your spot during peak hours and events with guaranteed availability.</p>
            </div>

            <!-- Feature 4 -->
            <div class="glass-card p-8 rounded-2xl border border-white/5 hover:border-emerald-500/50 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-2xl hover:shadow-emerald-500/20 bg-white/5 backdrop-blur-sm group">
                <div class="w-14 h-14 rounded-xl bg-emerald-500/10 flex items-center justify-center mb-6 group-hover:bg-emerald-500/20 transition-colors">
                    <svg class="w-7 h-7 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Cost Optimization</h3>
                <p class="text-gray-400 leading-relaxed">Dynamic pricing based on demand helps you find the most cost-effective parking. Save up to 30% compared to traditional parking.</p>
            </div>

            <!-- Feature 5 -->
            <div class="glass-card p-8 rounded-2xl border border-white/5 hover:border-blue-500/50 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-2xl hover:shadow-blue-500/20 bg-white/5 backdrop-blur-sm group">
                <div class="w-14 h-14 rounded-xl bg-blue-500/10 flex items-center justify-center mb-6 group-hover:bg-blue-500/20 transition-colors">
                    <svg class="w-7 h-7 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">QR-Based Entry</h3>
                <p class="text-gray-400 leading-relaxed">Contactless entry and exit using digital QR passes. No more lost paper tickets or waiting in lines to pay at the booth.</p>
            </div>

            <!-- Feature 6 -->
            <div class="glass-card p-8 rounded-2xl border border-white/5 hover:border-orange-500/50 transition-all duration-300 transform hover:-translate-y-2 hover:shadow-2xl hover:shadow-orange-500/20 bg-white/5 backdrop-blur-sm group">
                <div class="w-14 h-14 rounded-xl bg-orange-500/10 flex items-center justify-center mb-6 group-hover:bg-orange-500/20 transition-colors">
                    <svg class="w-7 h-7 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Admin Monitoring</h3>
                <p class="text-gray-400 leading-relaxed">Comprehensive dashboard for operators to view revenue, track occupancy rates, and manage slots with real-time analytics.</p>
            </div>
        </div>
        
    </div>
</div>
@endsection
