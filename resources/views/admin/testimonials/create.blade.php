<x-admin-layout>
    <h1 class="text-2xl font-bold">Add Testimonial</h1>

    <form method="POST" action="{{ route('admin.testimonials.store') }}" enctype="multipart/form-data" class="mt-6 max-w-2xl space-y-5" x-data="{ tab: 'en' }">
        @csrf
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-medium">Client Name</label>
                <input type="text" name="client_name" value="{{ old('client_name') }}" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="text-sm font-medium">Company</label>
                <input type="text" name="client_company" value="{{ old('client_company') }}" class="mt-1 w-full rounded-lg border-slate-300">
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
                <textarea name="message[{{ $locale }}]" rows="3" class="mt-1 w-full rounded-lg border-slate-300">{{ old("message.$locale") }}</textarea>
            </div>
        @endforeach

        <div>
            <label class="text-sm font-medium">Client Photo</label>
            <input type="file" name="client_photo" accept="image/*" class="mt-1 w-full">
        </div>
        <div>
            <label class="text-sm font-medium">Rating (1-5)</label>
            <input type="number" name="rating" min="1" max="5" value="{{ old('rating', 5) }}" class="mt-1 w-24 rounded-lg border-slate-300">
        </div>

        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" checked> Active
        </label>

        <button type="submit" class="rounded-lg bg-blue-600 px-6 py-2.5 font-semibold text-white hover:bg-blue-700">Save</button>
    </form>
</x-admin-layout>
