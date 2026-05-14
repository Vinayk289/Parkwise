@extends('layouts.main')

@section('content')
<div class="pt-24 pb-16 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-3xl mx-auto mb-16 animate-fade-in-up">
            <h2 class="text-indigo-400 font-semibold tracking-wide uppercase text-sm mb-2">Smart Pricing</h2>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Pay less for parking</h1>
            <p class="text-xl text-gray-400">Our dynamic pricing model ensures you get the best rates during off-peak hours and fair prices during peak demand.</p>
        </div>

        <!-- Pricing Comparison -->
        <div class="max-w-4xl mx-auto glass-card rounded-3xl border border-white/10 p-1 md:p-2 mb-16 relative overflow-hidden bg-[#0B0F19]/80 backdrop-blur-xl">
            <!-- Neon glow behind -->
            <div class="absolute inset-0 bg-gradient-to-r from-indigo-500/10 via-purple-500/10 to-pink-500/10 opacity-50 blur-xl"></div>
            
            <div class="relative grid md:grid-cols-2 gap-2 z-10">
                <!-- Traditional -->
                <div class="p-8 rounded-2xl bg-white/5 border border-white/5">
                    <h3 class="text-2xl font-bold text-gray-300 mb-2">Traditional Parking</h3>
                    <p class="text-gray-400 text-sm mb-6">Fixed high rates regardless of demand</p>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex items-center text-gray-400">
                            <svg class="w-5 h-5 text-red-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            Fixed ₹100/hour
                        </div>
                        <div class="flex items-center text-gray-400">
                            <svg class="w-5 h-5 text-red-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            Paper tickets (easy to lose)
                        </div>
                        <div class="flex items-center text-gray-400">
                            <svg class="w-5 h-5 text-red-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            Long queues for payment
                        </div>
                        <div class="flex items-center text-gray-400">
                            <svg class="w-5 h-5 text-red-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            No guaranteed spots
                        </div>
                    </div>
                </div>

                <!-- ParkWise -->
                <div class="p-8 rounded-2xl bg-gradient-to-br from-indigo-500/20 to-purple-600/20 border border-indigo-500/30 relative overflow-hidden">
                    <div class="absolute top-0 right-0 bg-indigo-500 text-white text-xs font-bold px-3 py-1 rounded-bl-lg">RECOMMENDED</div>
                    <h3 class="text-2xl font-bold text-white mb-2">ParkWise Smart</h3>
                    <p class="text-indigo-200 text-sm mb-6">Dynamic, demand-based pricing</p>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex items-center text-gray-200">
                            <svg class="w-5 h-5 text-emerald-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Dynamic ₹40 - ₹80/hour
                        </div>
                        <div class="flex items-center text-gray-200">
                            <svg class="w-5 h-5 text-emerald-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Digital QR code pass
                        </div>
                        <div class="flex items-center text-gray-200">
                            <svg class="w-5 h-5 text-emerald-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Auto-deduction wallet
                        </div>
                        <div class="flex items-center text-gray-200">
                            <svg class="w-5 h-5 text-emerald-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Pre-book guaranteed spots
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dynamic Pricing Explanation -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center p-6 bg-white/5 rounded-2xl border border-white/5">
                <div class="text-4xl mb-4">🌙</div>
                <h4 class="text-white font-bold mb-2">Off-Peak Hours</h4>
                <p class="text-gray-400 text-sm">Save up to 50% during low demand hours (10 PM - 8 AM).</p>
            </div>
            <div class="text-center p-6 bg-white/5 rounded-2xl border border-white/5">
                <div class="text-4xl mb-4">📍</div>
                <h4 class="text-white font-bold mb-2">Location Based</h4>
                <p class="text-gray-400 text-sm">Prices vary by zone. Walk 5 mins more to save 30%.</p>
            </div>
            <div class="text-center p-6 bg-white/5 rounded-2xl border border-white/5">
                <div class="text-4xl mb-4">📈</div>
                <h4 class="text-white font-bold mb-2">Demand Surge</h4>
                <p class="text-gray-400 text-sm">Prices increase slightly when lot is 90%+ full.</p>
            </div>
        </div>

    </div>
</div>
@endsection
