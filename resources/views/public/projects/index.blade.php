<x-app-layout>
    <section class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
        <h1 class="text-3xl font-bold">{{ __('nav.projects') }}</h1>

        <div class="mt-6 flex flex-wrap gap-2">
            <a href="{{ route('projects.index') }}"
               class="rounded-full px-4 py-1.5 text-sm {{ !request('category') ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600' }}">
                All
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('projects.index', ['category' => $category]) }}"
                   class="rounded-full px-4 py-1.5 text-sm {{ request('category') === $category ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600' }}">
                    {{ ucfirst($category) }}
                </a>
            @endforeach
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($projects as $project)
                <a href="{{ route('projects.show', $project) }}" class="group block overflow-hidden rounded-xl bg-white shadow-sm hover:shadow-lg transition">
                    @if($project->cover_image)
                        <img src="{{ asset('storage/' . $project->cover_image) }}" alt="{{ $project->title }}" loading="lazy" class="h-52 w-full object-cover transition duration-500 group-hover:scale-105">
                    @endif
                    <div class="p-5">
                        <span class="text-xs font-medium uppercase text-blue-600">{{ $project->category }}</span>
                        <h3 class="mt-1 font-semibold">{{ $project->title }}</h3>
                        <p class="mt-1 text-sm text-slate-500">{{ $project->location }}</p>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $projects->links() }}
        </div>
    </section>
</x-app-layout>
