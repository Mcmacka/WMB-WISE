<x-admin-layout>
    <h1 class="text-2xl font-bold">Edit Testimonial</h1>

    <form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}" enctype="multipart/form-data" class="mt-6 max-w-2xl space-y-5" x-data="{ tab: 'en' }">
        @csrf @method('PUT')
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-medium">Client Name</label>
                <input type="text" name="client_name" value="{{ old('client_name', $testimonial->client_name) }}" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="text-sm font-medium">Company</label>
                <input type="text" name="client_company" value="{{ old('client_company', $testimonial->client_company) }}" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
        </div>

        <div class="flex gap-2 border-b border-slate-200">
            @foreach (config('translatable.locales') as $locale)
                <button type="button" @click="tab = '{{ $locale }}'"
                        :class="tab === '{{ $locale }}' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500'"
                        class="border-b-2 px-4 py-2 text-sm font-medium uppercase">{{ $locale }}</button>
            @endforeach
        </div>
        @foreach (config('translatable.locales') as $locale)
            <div x-show="tab === '{{ $locale }}'" x-cloak>
                <label class="text-sm font-medium">Message ({{ strtoupper($locale) }})</label>
                <textarea name="message[{{ $locale }}]" rows="3" class="mt-1 w-full rounded-lg border-slate-300">{{ old("message.$locale", $testimonial->getTranslation('message', $locale)) }}</textarea>
            </div>
        @endforeach

        @if($testimonial->client_photo)
            <img src="{{ asset('storage/' . $testimonial->client_photo) }}" class="h-20 w-20 rounded-full object-cover">
        @endif
        <div>
            <label class="text-sm font-medium">Replace Photo</label>
            <input type="file" name="client_photo" accept="image/*" class="mt-1 w-full">
        </div>
        <div>
            <label class="text-sm font-medium">Rating (1-5)</label>
            <input type="number" name="rating" min="1" max="5" value="{{ old('rating', $testimonial->rating) }}" class="mt-1 w-24 rounded-lg border-slate-300">
        </div>

        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" @checked($testimonial->is_active)> Active
        </label>

        <button type="submit" class="rounded-lg bg-blue-600 px-6 py-2.5 font-semibold text-white hover:bg-blue-700">Update</button>
    </form>
</x-admin-layout>
