<x-app-layout>
    <section class="mx-auto max-w-6xl px-4 py-16 lg:px-8">
        <h1 class="text-3xl font-bold">Our Tools</h1>

        <div class="mt-10 grid gap-8 lg:grid-cols-2">
            @forelse ($tools as $tool)
                <article class="rounded-3xl border border-slate-700 bg-slate-900/80 p-6 shadow-sm">
                    @if ($tool->image)
                        <img src="{{ asset('storage/' . $tool->image) }}" alt="{{ $tool->title }}" class="mb-6 h-60 w-full rounded-3xl object-cover shadow-inner" />
                    @endif
                    <h2 class="text-2xl font-semibold text-white">{{ $tool->title }}</h2>
                    <p class="mt-4 text-slate-300">{{ $tool->description }}</p>
                </article>
            @empty
                <div class="col-span-2 rounded-3xl border border-slate-700 bg-slate-900/80 p-12 text-center text-slate-300">
                    <p class="text-lg font-semibold">No tools have been added yet.</p>
                    <p class="mt-3 text-sm text-slate-400">Add tool entries in the admin dashboard so this page can display multiple tool descriptions and images.</p>
                </div>
            @endforelse
        </div>
    </section>
</x-app-layout>
