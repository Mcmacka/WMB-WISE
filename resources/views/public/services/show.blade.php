<x-app-layout>
    <section class="mx-auto max-w-4xl px-4 py-16 lg:px-8">
        @if($service->image)
            <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" class="h-72 w-full rounded-2xl object-cover">
        @endif
        <h1 class="mt-8 text-3xl font-bold">{{ $service->title }}</h1>
        <p class="mt-4 leading-relaxed text-slate-600">{{ $service->description }}</p>

        @if(isset($related) && $related->isNotEmpty())
            <div class="mt-16">
                <h2 class="text-xl font-bold">Other Services</h2>
                <div class="mt-6 grid gap-4 sm:grid-cols-3">
                    @foreach ($related as $r)
                        <a href="{{ route('services.show', $r) }}" class="rounded-lg border border-slate-100 p-4 text-sm font-medium hover:bg-slate-50">
                            {{ $r->title }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
</x-app-layout>
