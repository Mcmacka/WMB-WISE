<x-app-layout>
    <section class="mx-auto max-w-7xl px-4 py-16 lg:px-8" x-data="{ lightbox: null }">
        <h1 class="text-3xl font-bold">{{ __('nav.gallery') }}</h1>

        @foreach ($items as $category => $group)
            <div class="mt-10">
                @if($category)
                    <h2 class="text-lg font-semibold text-slate-700">{{ $category }}</h2>
                @endif
                <div class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($group as $item)
                        <button @click="lightbox = '{{ asset('storage/' . $item->image) }}'" class="block overflow-hidden rounded-lg">
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" loading="lazy" class="h-40 w-full object-cover hover:scale-105 transition">
                        </button>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div x-show="lightbox" x-cloak @click="lightbox = null"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4">
            <img :src="lightbox" class="max-h-[90vh] max-w-full rounded-lg">
        </div>
    </section>
</x-app-layout>
