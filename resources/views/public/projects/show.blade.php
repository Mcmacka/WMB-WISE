<x-app-layout>
    <section class="mx-auto max-w-6xl px-4 py-16 lg:px-8">
        @if($project->cover_image)
            <img src="{{ asset('storage/' . $project->cover_image) }}" alt="{{ $project->title }}" class="h-80 w-full rounded-2xl object-cover">
        @endif

        <div class="mt-8 grid gap-10 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <span class="text-xs font-medium uppercase text-blue-600">{{ $project->category }}</span>
                <h1 class="mt-2 text-3xl font-bold">{{ $project->title }}</h1>
                <p class="mt-6 leading-relaxed text-slate-600">{{ $project->description }}</p>

                @if($project->images->isNotEmpty())
                    <div class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-3" x-data="{ lightbox: null }">
                        @foreach ($project->images as $image)
                            <button @click="lightbox = '{{ asset('storage/' . $image->path) }}'" class="block">
                                <img src="{{ asset('storage/' . $image->path) }}" alt="" loading="lazy" class="h-32 w-full rounded-lg object-cover">
                            </button>
                        @endforeach

                        <div x-show="lightbox" x-cloak @click="lightbox = null"
                             class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4">
                            <img :src="asset('storage/' . lightbox)" class="max-h-[90vh] max-w-full rounded-lg">
                        </div>
                    </div>
                @endif
            </div>

            <aside class="rounded-xl border border-slate-100 p-6">
                <dl class="space-y-4 text-sm">
                    <div><dt class="text-slate-400">Client</dt><dd class="font-medium">{{ $project->client ?? '—' }}</dd></div>
                    <div><dt class="text-slate-400">Location</dt><dd class="font-medium">{{ $project->location ?? '—' }}</dd></div>
                    <div><dt class="text-slate-400">Status</dt><dd class="font-medium">{{ ucfirst($project->status) }}</dd></div>
                </dl>
            </aside>
        </div>

        @if(isset($related) && $related->isNotEmpty())
            <div class="mt-16">
                <h2 class="text-xl font-bold">Related Projects</h2>
                <div class="mt-6 grid gap-6 md:grid-cols-3">
                    @foreach ($related as $r)
                        <a href="{{ route('projects.show', $r) }}" class="block overflow-hidden rounded-xl bg-white shadow-sm hover:shadow-md transition">
                            @if($r->cover_image)
                                <img src="{{ asset('storage/' . $project->cover_image) }}" alt="{{ $project->title }}" loading="lazy" class="h-52 w-full object-cover transition duration-500 group-hover:scale-105">
                            @endif
                            <div class="p-4 text-sm font-medium">{{ $r->title }}</div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
</x-app-layout>
