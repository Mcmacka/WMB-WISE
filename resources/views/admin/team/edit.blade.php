<x-admin-layout>
    <h1 class="text-2xl font-bold">Edit Team Member</h1>

    <form method="POST" action="{{ route('admin.team.update', $member) }}" enctype="multipart/form-data" class="mt-6 max-w-2xl space-y-5" x-data="{ tab: 'en' }">
        @csrf @method('PUT')
        <div>
            <label class="text-sm font-medium">Name</label>
            <input type="text" name="name" value="{{ old('name', $member->name) }}" class="mt-1 w-full rounded-lg border-slate-300">
        </div>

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
                    <label class="text-sm font-medium">Role Title ({{ strtoupper($locale) }})</label>
                    <input type="text" name="role[{{ $locale }}]" value="{{ old("role.$locale", $member->getTranslation('role', $locale)) }}" class="mt-1 w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label class="text-sm font-medium">Bio ({{ strtoupper($locale) }})</label>
                    <textarea name="bio[{{ $locale }}]" rows="3" class="mt-1 w-full rounded-lg border-slate-300">{{ old("bio.$locale", $member->getTranslation('bio', $locale)) }}</textarea>
                </div>
            </div>
        @endforeach

        @if($member->photo)
            <img src="{{ asset('storage/' . $member->photo) }}" class="h-24 w-24 rounded-full object-cover">
        @endif
        <div>
            <label class="text-sm font-medium">Replace Photo</label>
            <input type="file" name="photo" accept="image/*" class="mt-1 w-full">
        </div>
        <div>
            <label class="text-sm font-medium">LinkedIn URL</label>
            <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $member->linkedin_url) }}" class="mt-1 w-full rounded-lg border-slate-300">
        </div>
        <div>
            <label class="text-sm font-medium">Order</label>
            <input type="number" name="order" value="{{ old('order', $member->order) }}" class="mt-1 w-full rounded-lg border-slate-300">
        </div>

        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" @checked($member->is_active)> Active
        </label>

        <button type="submit" class="rounded-lg bg-blue-600 px-6 py-2.5 font-semibold text-white hover:bg-blue-700">Update</button>
    </form>
</x-admin-layout>
