<x-app-layout>
    <section class="mx-auto max-w-6xl px-4 py-16 lg:px-8">
        <h1 class="text-3xl font-bold">{{ __('contact.title') }}</h1>

        <div class="mt-10 grid gap-10 lg:grid-cols-2">
            <form method="POST" action="{{ route('contact.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="text-sm font-medium">{{ __('contact.name') }}</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="mt-1 w-full rounded-lg border-slate-300">
                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium">{{ __('contact.email') }}</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="mt-1 w-full rounded-lg border-slate-300">
                    @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium">{{ __('contact.phone') }}</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="mt-1 w-full rounded-lg border-slate-300">
                </div>

                <div>
                    <label class="text-sm font-medium">{{ __('contact.message') }}</label>
                    <textarea name="message" rows="5" class="mt-1 w-full rounded-lg border-slate-300">{{ old('message') }}</textarea>
                    @error('message') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white hover:bg-blue-700 transition">
                    {{ __('contact.send') }}
                </button>
            </form>

            <div class="overflow-hidden rounded-xl border border-slate-100">
                <iframe
                    src="https://www.google.com/maps/embed?pb=YOUR_EMBED_URL"
                    class="h-full min-h-[400px] w-full"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </section>
</x-app-layout>
