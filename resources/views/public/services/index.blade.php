<x-app-layout>
    <section class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
        <h1 class="text-3xl font-bold">{{ __('nav.services') }}</h1>

        <div class="mt-10 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($services as $service)
                <a href="{{ route('services.show', $service) }}" class="block rounded-xl border border-slate-100 p-6 shadow-sm hover:shadow-md transition">
                    @if($service->image)
                       <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" loading="lazy" class="mb-4 h-40 w-full rounded-lg object-cover">
                    @endif
                    <h3 class="text-lg font-semibold">{{ $service->title }}</h3>
                    <p class="mt-2 text-sm text-slate-500">{{ $service->summary }}</p>
                </a>
            @endforeach
        </div>
    </section>
</x-app-layout>
