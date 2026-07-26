<x-admin-layout>
    <h1 class="text-2xl font-bold">Edit Service</h1>

    <form method="POST" action="{{ route('admin.services.update', $service) }}" enctype="multipart/form-data" class="mt-6 max-w-3xl space-y-6" x-data="{ tab: 'en' }">
        @csrf @method('PUT')

        <div class="flex gap-2 border-b border-slate-200">
            @foreach (config('translatable.locales') as $locale)
                <button type="button" @click="tab = '{{ $locale }}'"
                        :class="tab === '{{ $locale }}' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500'"
                        class="border-b-2 px-4 py-2 text-sm font-medium uppercase">{{ $locale }}</button>
            @endforeach
        </div>

        @foreach (config('translatable.locales') as $locale)
            <div x-show="tab === '{{ $locale }}'" x-cloak class="space-y-4">
                <div>
                    <label class="text-sm font-medium">Title ({{ strtoupper($locale) }})</label>
                    <input type="text" name="title[{{ $locale }}]" value="{{ old("title.$locale", $service->getTranslation('title', $locale)) }}" class="mt-1 w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label class="text-sm font-medium">Summary ({{ strtoupper($locale) }})</label>
                    <input type="text" name="summary[{{ $locale }}]" value="{{ old("summary.$locale", $service->getTranslation('summary', $locale)) }}" class="mt-1 w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label class="text-sm font-medium">Description ({{ strtoupper($locale) }})</label>
                    <textarea name="description[{{ $locale }}]" rows="4" class="mt-1 w-full rounded-lg border-slate-300">{{ old("description.$locale", $service->getTranslation('description', $locale)) }}</textarea>
                </div>
            </div>
        @endforeach

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-medium">Icon</label>
                <input type="text" name="icon" value="{{ old('icon', $service->icon) }}" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="text-sm font-medium">Order</label>
                <input type="number" name="order" value="{{ old('order', $service->order) }}" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
        </div>

        @if($service->image)
            <img src="{{ asset('storage/' . $service->image) }}" class="h-32 w-48 rounded-lg object-cover">
        @endif
        <div>
            <label class="text-sm font-medium">Replace Image</label>
            <input type="file" name="image" accept="image/*" class="mt-1 w-full">
        </div>

        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" @checked($service->is_active)> Active
        </label>

        <button type="submit" class="rounded-lg bg-blue-600 px-6 py-2.5 font-semibold text-white hover:bg-blue-700">Update Service</button>
    </form>
</x-admin-layout>
