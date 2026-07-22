<x-app-layout>

    <style>
        .blueprint-grid {
            position: relative;
            background-color: #123A5C;
            background-image:
                linear-gradient(rgba(255,255,255,0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.06) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        .blueprint-grid .bg-overlay {
            position: absolute;
            inset: 0;
            z-index: 1;
            background: rgba(18, 58, 92, 0.70);
            backdrop-filter: blur(2px);
        }
        .blueprint-grid .hero-bg-image {
            position: absolute;
            inset: 0;
            z-index: 0;
            background-size: cover;
            background-position: center;
            transition: opacity 1.2s ease;
            opacity: 0;
        }
        .blueprint-grid .hero-bg-image.active {
            opacity: 1;
        }

        .dim-divider {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .dim-divider::before,
        .dim-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: repeating-linear-gradient(90deg, #C7D0D6 0 6px, transparent 6px 10px);
        }

        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        html.dark {
            background-color: #0f172a;
        }
        html.dark .bg-white {
            background-color: #1e293b !important;
        }
        html.dark .text-slate-900 {
            color: #f1f5f9 !important;
        }
        html.dark .text-slate-600 {
            color: #94a3b8 !important;
        }
        html.dark .border-slate-200 {
            border-color: #334155 !important;
        }
        html.dark #testimonials .text-slate-900 {
            color: #e2e8f0 !important;
        }
        html.dark #testimonials .text-slate-500 {
            color: #94a3b8 !important;
        }
        html.dark #testimonials .bg-slate-300 {
            background-color: #475569 !important;
        }

        .dark-toggle {
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            z-index: 999;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 9999px;
            padding: 0.6rem 1rem;
            color: white;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 8px 20px rgba(0,0,0,0.4);
        }
        .dark-toggle:hover {
            background: rgba(255,255,255,0.25);
            transform: scale(1.04);
        }
        html.dark .dark-toggle {
            background: rgba(0,0,0,0.6);
            border-color: rgba(255,255,255,0.1);
        }
    </style>

    {{-- STRUCTURED DATA --}}
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'ProfessionalService',
        'name' => config('app.name'),
        'description' => __('home.hero_subtitle'),
        'address' => ['@type' => 'PostalAddress', 'addressCountry' => 'TZ'],
        'areaServed' => 'Tanzania',
        'knowsAbout' => ['Civil Engineering', 'Structural Engineering', 'Infrastructure'],
        'url' => url('/'),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>

    {{-- HERO --}}
    @php
        $heroImages = [
            asset('images/hero/engineering-1.jpg'),
            asset('images/hero/engineering-2.jpg'),
            asset('images/hero/engineering-3.jpg'),
        ];
        $firstHero = $heroImages[0] ?? '';
    @endphp

    <section class="blueprint-grid relative overflow-hidden min-h-screen flex items-center"
             x-data='heroCarousel(@json($heroImages))'
             x-init="init()"
             role="banner">

        <template x-for="(image, index) in images" :key="index">
            <div class="hero-bg-image"
                 :class="{ 'active': index === current }"
                 :style="'background-image: url(' + image + ');'"
                 role="img"
                 :aria-label="'Background ' + (index+1)">
            </div>
        </template>
        <div class="bg-overlay"></div>

        <div class="relative z-10 mx-auto grid max-w-7xl gap-12 px-4 py-20 lg:grid-cols-5 lg:items-center lg:px-8 lg:py-28">
            <div class="lg:col-span-3">
                <span class="inline-block rounded bg-white/10 px-3 py-1 font-mono text-xs uppercase tracking-[0.2em] text-cyan-300 backdrop-blur">
                    {{ __('home.eyebrow') }}
                </span>
                <h1 class="mt-5 font-sans text-4xl font-semibold leading-[1.1] text-white lg:text-6xl">
                    {{ __('home.hero_title') }}
                </h1>
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-slate-300">
                    {{ __('home.hero_subtitle') }}
                </p>
                <div class="mt-9 flex flex-wrap gap-4">
                    <a href="{{ route('projects.index') }}" class="rounded-md bg-orange-600 px-7 py-3.5 text-sm font-semibold text-white shadow-lg shadow-orange-600/20 hover:bg-orange-500 hover:shadow-xl transition-all">
                        {{ __('home.view_projects') }}
                    </a>
                    <a href="{{ route('contact.create') }}" class="rounded-md border border-white/30 bg-white/5 px-7 py-3.5 text-sm font-semibold text-white backdrop-blur hover:bg-white/10 hover:border-white transition-all">
                        {{ __('Contact us') }}
                    </a>
                </div>
            </div>

            <div class="lg:col-span-2 reveal">
                <div class="ml-auto max-w-sm rounded-lg border border-white/20 bg-slate-900/60 font-mono text-xs text-slate-200 shadow-2xl backdrop-blur-md">
                    <div class="border-b border-white/20 px-5 py-3.5 text-sm font-semibold tracking-wide text-white flex items-center justify-between">
                        <span>{{ config('app.name') }}</span>
                        <span class="h-2 w-2 rounded-full bg-orange-500 animate-pulse" aria-hidden="true"></span>
                    </div>
                    <dl class="divide-y divide-white/10">
                        <div class="flex justify-between px-5 py-3"><dt class="text-slate-400">Discipline</dt><dd class="font-medium text-white">Civil / Structural</dd></div>
                        <div class="flex justify-between px-5 py-3"><dt class="text-slate-400">Region</dt><dd class="font-medium text-white">Tanzania</dd></div>
                        <div class="flex justify-between px-5 py-3"><dt class="text-slate-400">Scale</dt><dd class="font-medium text-white">NTS</dd></div>
                        <div class="flex justify-between px-5 py-3"><dt class="text-slate-400">Rev.</dt><dd class="font-medium text-white">{{ now()->year }}</dd></div>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Stats --}}
        <div class="relative z-10 mx-auto max-w-6xl px-4 pb-16 lg:px-8">
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                @php
                    $statItems = [
                        ['key' => 'projects_completed', 'label' => __('home.stat_projects')],
                        ['key' => 'years_experience', 'label' => __('home.stat_years')],
                        ['key' => 'clients_served', 'label' => __('home.stat_clients')],
                        ['key' => 'ongoing_projects', 'label' => __('home.stat_ongoing')],
                    ];
                @endphp
                @foreach ($statItems as $item)
                    @php $value = $stats[$item['key']] ?? 0; @endphp
                    <div class="group relative border border-white/20 bg-white/5 px-6 py-5 backdrop-blur transition hover:border-orange-500/80 reveal"
                         x-data="counter({{ $value }})"
                         x-init="observe()">
                        <span class="absolute -left-px -top-px h-3 w-3 border-l-2 border-t-2 border-orange-500"></span>
                        <span class="absolute -right-px -bottom-px h-3 w-3 border-r-2 border-b-2 border-orange-500"></span>
                        <div class="font-mono text-3xl font-bold tracking-tight text-white">
                            <span x-text="display"></span><span class="text-orange-500">+</span>
                        </div>
                        <div class="mt-1 text-xs uppercase tracking-wider text-slate-300">{{ $item['label'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SERVICES --}}
    @if(isset($services) && $services->count() > 0)
        <section id="services" class="mx-auto max-w-7xl px-4 py-24 lg:px-8">
            <div class="dim-divider">
                <span class="font-mono text-xs uppercase tracking-[0.2em] text-slate-500">{{ __('home.our_services') }}</span>
            </div>
            <div class="mt-12 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($services as $service)
                    <a href="{{ route('services.show', $service) }}"
                       class="group flex flex-col justify-between overflow-hidden rounded-lg border border-slate-200 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-sky-700 hover:shadow-xl reveal"
                       x-data="{ tilt: false }"
                       @mouseenter="tilt = true"
                       @mouseleave="tilt = false"
                       :style="tilt ? 'transform: perspective(800px) rotateX(2deg) rotateY(4deg) scale(1.02);' : ''">
                        <div>
                            @if($service->image)
                                <div class="mb-5 overflow-hidden rounded bg-slate-100">
                                    <img src="{{ Storage::url($service->image) }}" alt="{{ $service->title }}" loading="lazy" class="h-48 w-full object-cover transition-transform duration-500 group-hover:scale-105">
                                </div>
                            @endif {{-- /if service->image --}}
                            <h3 class="font-sans text-xl font-semibold text-slate-900 group-hover:text-sky-700 transition-colors">{{ $service->title }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $service->summary }}</p>
                        </div>
                        <div class="mt-6 flex items-center gap-2 font-mono text-xs uppercase tracking-wide text-sky-700 group-hover:text-orange-600 transition-colors">
                            <span>{{ __('home.learn_more') }}</span>
                            <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif {{-- /if services --}}

    {{-- FEATURED PROJECTS --}}
    @if(isset($featuredProjects) && $featuredProjects->count() > 0)
        <section id="featured-projects" class="bg-slate-950 py-24 text-white">
            <div class="mx-auto max-w-7xl px-4 lg:px-8">
                <div class="dim-divider">
                    <span class="font-mono text-xs uppercase tracking-[0.2em] text-slate-400">{{ __('home.featured_projects') }}</span>
                </div>
                <div class="mt-12 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($featuredProjects as $index => $project)
                        <a href="{{ route('projects.show', $project) }}"
                           class="group block overflow-hidden rounded-lg border border-white/10 bg-white/5 transition-all duration-300 hover:-translate-y-1 hover:border-orange-500 reveal"
                           x-data="{ glow: false }"
                           @mouseenter="glow = true"
                           @mouseleave="glow = false"
                           :style="glow ? 'box-shadow: 0 0 30px -5px rgba(234, 88, 12, 0.4);' : ''">
                            @if($project->cover_image)
                                <div class="relative overflow-hidden">
                                    <img src="{{ asset('storage/' . $project->cover_image) }}" alt="{{ $project->title }}" loading="lazy" class="h-60 w-full object-cover transition duration-700 group-hover:scale-110">
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent opacity-60"></div>
                                    <span class="absolute left-3 top-3 rounded bg-slate-950/90 px-2.5 py-1 font-mono text-[11px] font-medium tracking-wide text-slate-200 backdrop-blur">
                                        SHEET {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                </div>
                            @endif {{-- /if cover_image --}}
                            <div class="p-6">
                                <span class="font-mono text-xs uppercase tracking-widest text-orange-500">{{ $project->category }}</span>
                                <h3 class="mt-2 font-sans text-lg font-semibold text-white group-hover:text-orange-500 transition-colors">{{ $project->title }}</h3>
                                <p class="mt-1 text-sm text-slate-400 flex items-center gap-1.5">
                                    <svg class="h-3.5 w-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    {{ $project->location }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
                <div class="mt-14 text-center">
                    <a href="{{ route('projects.index') }}" class="inline-block rounded-md border border-white/30 px-8 py-3.5 text-sm font-semibold text-white backdrop-blur hover:bg-white/10 hover:border-white transition-all">
                        {{ __('home.view_projects') }}
                    </a>
                </div>
            </div>
        </section>
    @endif {{-- /if featuredProjects --}}

    {{-- TESTIMONIALS --}}
    @if(isset($testimonials) && $testimonials->count() > 0)
        <section id="testimonials" class="mx-auto max-w-4xl px-4 py-24 lg:px-8">
            <div class="dim-divider">
                <span class="font-mono text-xs uppercase tracking-[0.2em] text-slate-500">{{ __('home.testimonials') }}</span>
            </div>
            <div class="mt-12" x-data="testimonialCarousel({{ $testimonials->count() }})" x-init="init()">
                <div class="relative min-h-[180px] flex items-center justify-center" role="region" aria-roledescription="carousel" aria-label="Testimonials">
                    @foreach ($testimonials as $i => $t)
                        <div x-show="active === {{ $i }}"
                             x-transition:enter="transition ease-out duration-500"
                             x-transition:enter-start="opacity-0 translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-cloak
                             class="absolute inset-0 text-center flex flex-col justify-center items-center"
                             role="group"
                             :aria-label="'Testimonial ' + ({{ $i }} + 1) + ' of ' + total">
                            <svg class="h-8 w-8 text-sky-700/20 mb-3" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                            <p class="font-sans text-xl leading-relaxed text-slate-900 lg:text-2xl italic">&ldquo;{{ $t->message }}&rdquo;</p>
                            <p class="mt-6 font-mono text-sm font-semibold text-sky-700">{{ $t->client_name }}</p>
                            <p class="text-xs uppercase tracking-wider text-slate-500 mt-0.5">{{ $t->client_company }}</p>
                        </div>
                    @endforeach
                </div>
                @if($testimonials->count() > 1)
                    <div class="mt-10 flex justify-center gap-2" role="tablist" aria-label="Testimonial controls">
                        @foreach ($testimonials as $i => $t)
                            <button @click="goTo({{ $i }})"
                                    :class="active === {{ $i }} ? 'bg-orange-600 w-8' : 'bg-slate-300 w-4'"
                                    class="h-1.5 rounded-full transition-all duration-300"
                                    :aria-label="'Show testimonial ' + ({{ $i }} + 1)"
                                    :aria-selected="active === {{ $i }}"
                                    role="tab">
                            </button>
                        @endforeach
                    </div>
                @endif {{-- /if count > 1 --}}
            </div>
        </section>
    @endif {{-- /if testimonials --}}

    {{-- DARK MODE TOGGLE --}}
    <button class="dark-toggle"
            x-data="darkMode()"
            x-init="init()"
            @click="toggle()"
            :aria-label="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
            title="Toggle dark mode">
        <template x-if="isDark"><span>☀️ Light</span></template>
        <template x-if="!isDark"><span>🌙 Dark</span></template>
    </button>

    {{-- ALPINE SCRIPTS --}}
    <script>
        document.addEventListener('alpine:init', () => {

            Alpine.data('heroCarousel', (images) => ({
                images: images,
                current: 0,
                interval: null,
                init() {
                    this.interval = setInterval(() => {
                        this.current = (this.current + 1) % this.images.length;
                    }, 6000);
                    this.$nextTick(() => {
                        const observer = new IntersectionObserver((entries) => {
                            entries.forEach(entry => {
                                if (entry.isIntersecting) {
                                    entry.target.classList.add('visible');
                                }
                            });
                        }, { threshold: 0.1 });
                        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
                    });
                },
                destroy() { clearInterval(this.interval); }
            }));

            Alpine.data('counter', (target) => ({
                display: 0,
                observed: false,
                observe() {
                    const el = this.$el;
                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting && !this.observed) {
                                this.observed = true;
                                this.animate();
                                observer.disconnect();
                            }
                        });
                    }, { threshold: 0.5 });
                    observer.observe(el);
                },
                animate() {
                    const duration = 2000;
                    const steps = 60;
                    const increment = target / steps;
                    let current = 0;
                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= target) {
                            this.display = Math.round(target);
                            clearInterval(timer);
                        } else {
                            this.display = Math.round(current);
                        }
                    }, duration / steps);
                }
            }));

            Alpine.data('testimonialCarousel', (total) => ({
                active: 0,
                total: total,
                interval: null,
                init() {
                    this.startAutoPlay();
                    this.$el.addEventListener('mouseenter', () => clearInterval(this.interval));
                    this.$el.addEventListener('mouseleave', () => this.startAutoPlay());
                    this.$el.addEventListener('keydown', (e) => {
                        if (e.key === 'ArrowRight') { e.preventDefault(); this.next(); }
                        else if (e.key === 'ArrowLeft') { e.preventDefault(); this.prev(); }
                    });
                },
                startAutoPlay() {
                    clearInterval(this.interval);
                    this.interval = setInterval(() => this.next(), 6000);
                },
                goTo(index) { this.active = index; this.startAutoPlay(); },
                next() { this.active = (this.active + 1) % this.total; },
                prev() { this.active = (this.active - 1 + this.total) % this.total; }
            }));

            Alpine.data('darkMode', () => ({
                isDark: false,
                init() {
                    const stored = localStorage.getItem('darkMode');
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                    this.isDark = stored !== null ? stored === 'true' : prefersDark;
                    this.apply();
                },
                toggle() {
                    this.isDark = !this.isDark;
                    localStorage.setItem('darkMode', this.isDark);
                    this.apply();
                },
                apply() {
                    document.documentElement.classList.toggle('dark', this.isDark);
                }
            }));

        });
    </script>

    {{-- Preload first hero image --}}
    @if(!empty($firstHero))
        <link rel="preload" as="image" href="{{ $firstHero }}" fetchpriority="high">
    @endif {{-- /if firstHero --}}

</x-app-layout>