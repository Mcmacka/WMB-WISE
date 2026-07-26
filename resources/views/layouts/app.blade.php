<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Alpine.js (Kama haijasajiliwa moja kwa moja kupitia app.js) -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <!-- Staili za ziada kutoka kwenye kurasa husika -->
        @stack('styles')
    </head>
    <body class="font-sans antialiased bg-[#0B253A] text-white flex flex-col min-h-screen" x-data="{ mobileMenuOpen: false }">
        
        <div class="min-h-screen bg-[#0B253A] flex flex-col flex-grow">
            
            {{-- Navigation ya kawaida au uliyoiweka --}}
            @include('layouts.navigation')

            <!-- Mobile Sidebar / Drawer (Inafunguka skrini ikiwa ndogo) -->
            <div x-show="mobileMenuOpen" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="-translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="-translate-x-full"
                 class="fixed inset-y-0 left-0 z-50 w-72 bg-slate-900 text-white p-6 shadow-2xl md:hidden flex flex-col justify-between"
                 style="display: none;">
                 
                <div>
                    <div class="flex items-center justify-between border-b border-white/10 pb-4 mb-6">
                        <span class="font-bold text-lg">{{ config('app.name') }}</span>
                        <button @click="mobileMenuOpen = false" class="text-slate-400 hover:text-white focus:outline-none">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <nav class="flex flex-col gap-4 font-mono text-sm tracking-wider">
                        <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="hover:text-blue-400 transition py-2 border-b border-white/5">Home</a>
                        <a href="{{ route('home') }}#services" @click="mobileMenuOpen = false" class="hover:text-blue-400 transition py-2 border-b border-white/5">Our Services</a>
                        <a href="{{ route('home') }}#featured-projects" @click="mobileMenuOpen = false" class="hover:text-blue-400 transition py-2 border-b border-white/5">Featured Projects</a>
                        <a href="{{ route('home') }}#testimonials" @click="mobileMenuOpen = false" class="hover:text-blue-400 transition py-2 border-b border-white/5">Testimonials</a>
                        <a href="{{ route('contact.create') }}" @click="mobileMenuOpen = false" class="hover:text-blue-400 transition py-2 border-b border-white/5">Contact</a>
                    </nav>
                </div>
                
                <div class="font-mono text-xs text-slate-400 pt-6 border-t border-white/10">
                    <p>Discipline: Civil / Structural</p>
                    <p class="mt-1">Tanzania Region</p>
                </div>
            </div>

            <!-- Kivuli nyuma ya sidebar ikiwa wazi -->
            <div x-show="mobileMenuOpen" @click="mobileMenuOpen = false" class="fixed inset-0 bg-black/50 z-40 md:hidden" style="display: none;"></div>

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-[#123A5C] border-b border-white/10 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 text-white">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-grow bg-[#123A5C] text-white">
                {{ $slot }}
            </main>
        </div>

        {{-- Bottom Layout / Footer (Inabeba taarifa za kampuni chini kabisa) --}}
        <footer class="bg-[#0B253A] text-slate-300 border-t border-slate-800 mt-auto">
            <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
                <div class="grid gap-12 md:grid-cols-2 lg:grid-cols-4">
                    
                    <!-- Company Info -->
                    <div>
                        <h3 class="font-display text-lg font-semibold text-white flex items-center gap-2">
                            <span class="h-2.5 w-2.5 bg-orange-500 inline-block"></span>
                            {{ $siteSettings['company_name'] ?? config('app.name') }}
                        </h3>
                        <p class="mt-4 text-sm leading-relaxed text-slate-400">
                            {{ $siteSettings['company_description'] ?? 'Providing world-class civil, structural, and industrial engineering drafting, design, and project management solutions across Tanzania and East Africa.' }}
                        </p>
                        <div class="mt-5 flex flex-wrap gap-3 text-sm">
                            @if(!empty($siteSettings['facebook_url']))
                                <a href="{{ $siteSettings['facebook_url'] }}" target="_blank" rel="noopener" class="text-blue-400 hover:text-white">Facebook</a>
                            @endif
                            @if(!empty($siteSettings['twitter_url']))
                                <a href="{{ $siteSettings['twitter_url'] }}" target="_blank" rel="noopener" class="text-blue-400 hover:text-white">Twitter</a>
                            @endif
                            @if(!empty($siteSettings['linkedin_url']))
                                <a href="{{ $siteSettings['linkedin_url'] }}" target="_blank" rel="noopener" class="text-blue-400 hover:text-white">LinkedIn</a>
                            @endif
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div>
                        <h4 class="font-mono text-xs uppercase tracking-[0.2em] text-white">Navigation</h4>
                        <ul class="mt-4 space-y-2 text-sm">
                            <li><a href="{{ route('home') }}" class="hover:text-white transition">Home</a></li>
                            <li><a href="{{ route('services.index') }}" class="hover:text-white transition">Services</a></li>
                            <li><a href="{{ route('projects.index') }}" class="hover:text-white transition">Projects</a></li>
                            <li><a href="{{ route('contact.create') }}" class="hover:text-white transition">Request a Quote</a></li>
                        </ul>
                    </div>

                    <!-- Contact Details -->
                    <div>
                        <h4 class="font-mono text-xs uppercase tracking-[0.2em] text-white">Headquarters</h4>
                        <p class="mt-4 text-sm text-slate-400 leading-relaxed font-mono">
                            {{ $siteSettings['company_address'] ?? 'Dar es Salaam, Tanzania' }}<br>
                            {{ $siteSettings['company_po_box'] ?? 'P.O. Box 0000' }}<br>
                            Email: <a href="mailto:{{ $siteSettings['contact_email'] ?? 'info@company.co.tz' }}" class="text-blue-400 hover:text-white">{{ $siteSettings['contact_email'] ?? 'info@company.co.tz' }}</a><br>
                            Phone: <a href="tel:{{ $siteSettings['contact_phone'] ?? '+255 000 000 000' }}" class="text-blue-400 hover:text-white">{{ $siteSettings['contact_phone'] ?? '+255 000 000 000' }}</a>
                        </p>
                        @if(!empty($siteSettings['whatsapp_number']))
                            <p class="mt-3 text-sm text-slate-400 font-mono">
                                WhatsApp: <a href="https://wa.me/{{ preg_replace('/\D+/', '', $siteSettings['whatsapp_number']) }}" class="text-blue-400 hover:text-white">{{ $siteSettings['whatsapp_number'] }}</a>
                            </p>
                        @endif
                    </div>

                    <!-- Engineering Stamp / Technical Note -->
                    <div class="border border-white/10 p-5 bg-white/5 rounded backdrop-blur">
                        <span class="font-mono text-[10px] uppercase text-blue-400 tracking-widest block mb-2">Technical Standard</span>
                        <p class="text-xs text-slate-400 font-mono">
                            All plans and structural documents compiled in accordance with standard East African regulations.
                        </p>
                    </div>

                </div>

                <div class="mt-12 border-t border-white/10 pt-8 flex flex-col sm:flex-row items-center justify-between text-xs font-mono text-slate-500">
                    <p>&copy; {{ now()->year }} {{ config('app.name') }}. All rights reserved.</p>
                    <p class="mt-4 sm:mt-0">Engineered for Precision &bull; NTS</p>
                </div>
            </div>
        </footer>

        @stack('scripts')
    </body>
</html>