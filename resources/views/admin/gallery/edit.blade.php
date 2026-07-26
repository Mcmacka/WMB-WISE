<x-admin-layout>
    <h1 class="text-2xl font-bold">Edit Gallery Image</h1>

    <form method="POST" action="{{ route('admin.gallery.update', $item) }}" enctype="multipart/form-data" class="mt-6 max-w-lg space-y-5">
        @csrf @method('PUT')
        <img src="{{ asset('storage/' . $item->image) }}" class="h-32 w-48 rounded-lg object-cover">
        <div>
            <label class="text-sm font-medium">Replace Image</label>
            <input type="file" name="image" accept="image/*" class="mt-1 w-full">
        </div>
        <div>
            <label class="text-sm font-medium">Category</label>
            <input type="text" name="category" value="{{ old('category', $item->category) }}" class="mt-1 w-full rounded-lg border-slate-300">
        </div>
        <div>
            <label class="text-sm font-medium">Title (English)</label>
            <input type="text" name="title[en]" value="{{ old('title.en', $item->getTranslation('title', 'en')) }}" class="mt-1 w-full rounded-lg border-slate-300">
        </div>
        <button type="submit" class="rounded-lg bg-blue-600 px-6 py-2.5 font-semibold text-white hover:bg-blue-700">Update</button>
    </form>
</x-admin-layout>
