<x-app-layout>
    <section class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
        <h1 class="text-3xl font-bold">{{ __('nav.team') }}</h1>

        <div class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($members as $member)
                <div class="text-center">
                    @if($member->photo)
                        <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}" loading="lazy" class="mx-auto h-40 w-40 rounded-full object-cover">
                    @endif
                    <h3 class="mt-4 font-semibold">{{ $member->name }}</h3>
                    <p class="text-sm text-slate-500">{{ $member->role }}</p>
                    @if($member->linkedin_url)
                        <a href="{{ $member->linkedin_url }}" target="_blank" rel="noopener" class="mt-2 inline-block text-sm text-blue-600">LinkedIn</a>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
</x-app-layout>
