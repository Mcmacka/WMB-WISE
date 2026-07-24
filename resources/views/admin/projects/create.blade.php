<x-admin-layout>
    <h1 class="text-2xl font-bold">New Project</h1>

    <form method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data" class="mt-6 max-w-3xl space-y-6" x-data="{ tab: 'en' }">
        @csrf

        <div class="flex gap-2 border-b border-slate-200">
            @foreach (config('translatable.locales') as $locale)
                <button type="button" @click="tab = '{{ $locale }}'"
                        :class="tab === '{{ $locale }}' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500'"
                        class="border-b-2 px-4 py-2 text-sm font-medium uppercase">
                    {{ $locale }}
                </button>
            @endforeach
        </div>

        @foreach (config('translatable.locales') as $locale)
            <div x-show="tab === '{{ $locale }}'" x-cloak class="space-y-4">
                <div>
                    <label class="text-sm font-medium">Title ({{ strtoupper($locale) }})</label>
                    <input type="text" name="title[{{ $locale }}]" value="{{ old("title.$locale") }}" class="mt-1 w-full rounded-lg border-slate-300">
                    @error("title.$locale") <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-sm font-medium">Description ({{ strtoupper($locale) }})</label>
                    <textarea name="description[{{ $locale }}]" rows="4" class="mt-1 w-full rounded-lg border-slate-300">{{ old("description.$locale") }}</textarea>
                </div>
            </div>
        @endforeach

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-medium">Client</label>
                <input type="text" name="client" value="{{ old('client') }}" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="text-sm font-medium">Location</label>
                <input type="text" name="location" value="{{ old('location') }}" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="text-sm font-medium">Category</label>
                <input type="text" name="category" value="{{ old('category') }}" class="mt-1 w-full rounded-lg border-slate-300">
                @error('category') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-sm font-medium">Status</label>
                <select name="status" class="mt-1 w-full rounded-lg border-slate-300">
                    <option value="planned">Planned</option>
                    <option value="ongoing">Ongoing</option>
                    <option value="completed" selected>Completed</option>
                </select>
            </div>
            <div>
                <label class="text-sm font-medium">Started</label>
                <input type="date" name="started_at" value="{{ old('started_at') }}" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="text-sm font-medium">Completed</label>
                <input type="date" name="completed_at" value="{{ old('completed_at') }}" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
        </div>

        <div>
            <label class="text-sm font-medium">Cover Image</label>
            <input type="file" name="cover_image" accept="image/*" class="mt-1 w-full">
        </div>

        <div>
            <label class="text-sm font-medium">Gallery Images (multiple)</label>
            <input type="file" name="gallery[]" accept="image/*" multiple class="mt-1 w-full">
        </div>

        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_featured" value="1"> Feature on homepage
        </label>

        <button type="submit" class="rounded-lg bg-blue-600 px-6 py-2.5 font-semibold text-white hover:bg-blue-700">
            Save Project
        </button>
    </form>
</x-admin-layout>
