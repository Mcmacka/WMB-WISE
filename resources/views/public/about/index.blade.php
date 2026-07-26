<x-app-layout>
    @php
        $aboutText = \App\Models\Setting::get('about_text') ?? 'We are a Tanzanian engineering and design firm specializing in civil and structural projects across East Africa. Our team brings together technical excellence, practical experience, and a collaborative approach to deliver projects that are safe, efficient, and built to last. From concept design to construction support, we help clients develop infrastructure, industrial facilities, and high-value commercial buildings with high standards of quality and regulatory compliance.';
        $aboutImage = \App\Models\Setting::get('about_image');
    @endphp

    <section class="mx-auto max-w-4xl px-4 py-16 lg:px-8">
        <h1 class="text-3xl font-bold">About Us</h1>
        <div class="mt-8 space-y-8 text-slate-300">
            <div class="grid gap-8 lg:grid-cols-[1.5fr_1fr]">
                <div class="prose prose-invert max-w-none leading-relaxed text-slate-300">
                    {!! nl2br(e($aboutText)) !!}
                </div>
                @if($aboutImage)
                    <div class="overflow-hidden rounded-3xl border border-slate-700 bg-slate-900/80 p-4">
                        <img src="{{ asset('storage/' . $aboutImage) }}" alt="About us image" class="h-full w-full rounded-3xl object-cover">
                    </div>
                @endif
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="rounded-3xl border border-slate-700 bg-slate-900/80 p-6">
                    <h2 class="text-xl font-semibold text-white">Our Mission</h2>
                    <p class="mt-3 text-sm text-slate-400">To deliver engineering solutions that combine innovation, safety, and local knowledge for lasting impact.</p>
                </div>
                <div class="rounded-3xl border border-slate-700 bg-slate-900/80 p-6">
                    <h2 class="text-xl font-semibold text-white">Our Values</h2>
                    <p class="mt-3 text-sm text-slate-400">Integrity, quality, client focus, and continued investment in people and processes.</p>
                </div>
                <div class="rounded-3xl border border-slate-700 bg-slate-900/80 p-6">
                    <h2 class="text-xl font-semibold text-white">Our Commitment</h2>
                    <p class="mt-3 text-sm text-slate-400">To deliver every project responsibly, on time, and with measurable benefits for the community.</p>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
