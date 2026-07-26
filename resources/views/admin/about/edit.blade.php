<x-admin-layout>
    <h1 class="text-2xl font-bold">About Page</h1>

    <form method="POST" action="{{ route('admin.about.update') }}" enctype="multipart/form-data" class="mt-6 max-w-2xl space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="text-sm font-medium">About Us Text</label>
            <textarea name="about_text" rows="6" class="mt-1 w-full rounded-lg border-slate-300">{{ $settings['about_text'] ?? '' }}</textarea>
        </div>

        <div>
            @if($aboutImage = $settings['about_image'] ?? null)
                <img src="{{ asset('storage/' . $aboutImage) }}" class="mb-3 h-40 w-auto rounded-3xl border border-slate-700 object-cover">
            @endif
            <label class="text-sm font-medium">About Us Image</label>
            <input type="file" name="about_image" accept="image/*" class="mt-1 w-full rounded-lg border-slate-300">
            <p class="text-sm text-slate-500">Upload an image for the About Us page.</p>
        </div>

        <button type="submit" class="rounded-lg bg-blue-600 px-6 py-2.5 font-semibold text-white hover:bg-blue-700">Save About Page</button>
    </form>
</x-admin-layout>
