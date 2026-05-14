@extends('layouts.main')

@section('content')
<div class="pt-24 pb-16 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-3xl mx-auto mb-16 animate-fade-in-up">
            <h2 class="text-indigo-400 font-semibold tracking-wide uppercase text-sm mb-2">Contact Us</h2>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Let's get in touch</h1>
            <p class="text-xl text-gray-400">Have questions about our smart parking solution? Reach out to our team.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 bg-[#0B0F19]/80 backdrop-blur-xl border border-white/10 rounded-3xl overflow-hidden p-1">
            
            <!-- Contact Form -->
            <div class="p-8 lg:p-12">
                <form class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">First Name</label>
                            <input type="text" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors" placeholder="John">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Last Name</label>
                            <input type="text" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors" placeholder="Doe">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Email Address</label>
                        <input type="email" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors" placeholder="john@example.com">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Message</label>
                        <textarea rows="4" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors" placeholder="How can we help you?"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-400 hover:to-purple-500 text-white py-4 rounded-xl font-bold shadow-lg shadow-indigo-500/30 transition-all transform hover:-translate-y-0.5">
                        Send Message
                    </button>
                </form>
            </div>

            <!-- Contact Info & Map -->
            <div class="bg-white/5 p-8 lg:p-12 border-l border-white/10 flex flex-col">
                <div class="space-y-8 mb-8 flex-grow">
                    <div>
                        <h3 class="text-xl font-bold text-white mb-2">Office Headquarters</h3>
                        <p class="text-gray-400">Cyber City, Phase 2<br>Gurugram, Haryana 122002<br>India</p>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white mb-2">Contact Info</h3>
                        <p class="text-gray-400 flex items-center gap-2 mb-2">
                            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            support@parkwise.io
                        </p>
                        <p class="text-gray-400 flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            +91 1800 123 4567
                        </p>
                    </div>
                </div>

                <div class="h-48 w-full rounded-xl overflow-hidden bg-white/10 relative">
                    <!-- Embedded map placeholder -->
                    <iframe width="100%" height="100%" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://www.openstreetmap.org/export/embed.html?bbox=77.0863%2C28.4907%2C77.0963%2C28.5007&amp;layer=mapnik&amp;marker=28.4957%2C77.0913" style="filter: invert(90%) hue-rotate(180deg) brightness(85%) contrast(90%);"></iframe>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
