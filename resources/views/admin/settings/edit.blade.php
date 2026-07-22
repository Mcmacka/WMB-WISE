<x-admin-layout>
    <h1 class="text-2xl font-bold">Website Settings</h1>

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="mt-6 max-w-2xl space-y-6" x-data="{ tab: 'en' }">
        @csrf @method('PUT')

        <div>
            @if($logo = $settings['site_logo'] ?? null)
                <img src="{{ Storage::url($logo) }}" class="h-12 w-auto mb-2">
            @endif
            <label class="text-sm font-medium">Site Logo</label>
            <input type="file" name="logo" accept="image/*" class="mt-1 w-full">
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
                    <label class="text-sm font-medium">SEO Title ({{ strtoupper($locale) }})</label>
                    <input type="text" name="seo_title[{{ $locale }}]" value="{{ ($settings['seo_title'] ?? [])[$locale] ?? '' }}" class="mt-1 w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label class="text-sm font-medium">SEO Description ({{ strtoupper($locale) }})</label>
                    <textarea name="seo_description[{{ $locale }}]" rows="2" class="mt-1 w-full rounded-lg border-slate-300">{{ ($settings['seo_description'] ?? [])[$locale] ?? '' }}</textarea>
                </div>
            </div>
        @endforeach

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-medium">Facebook URL</label>
                <input type="url" name="facebook_url" value="{{ $settings['facebook_url'] ?? '' }}" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="text-sm font-medium">Twitter/X URL</label>
                <input type="url" name="twitter_url" value="{{ $settings['twitter_url'] ?? '' }}" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="text-sm font-medium">LinkedIn URL</label>
                <input type="url" name="linkedin_url" value="{{ $settings['linkedin_url'] ?? '' }}" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="text-sm font-medium">WhatsApp Number</label>
                <input type="text" name="whatsapp_number" value="{{ $settings['whatsapp_number'] ?? '' }}" placeholder="+255..." class="mt-1 w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="text-sm font-medium">Contact Email</label>
                <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="text-sm font-medium">Contact Phone</label>
                <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
        </div>

        <button type="submit" class="rounded-lg bg-blue-600 px-6 py-2.5 font-semibold text-white hover:bg-blue-700">Save Settings</button>
    </form>
</x-admin-layout>
