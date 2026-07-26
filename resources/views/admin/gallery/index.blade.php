<x-admin-layout>
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Gallery</h1>
        <a href="{{ route('admin.gallery.create') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">+ Add Image</a>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-6">
        @foreach ($items as $item)
            <div class="group relative overflow-hidden rounded-lg">
                <img src="{{ asset('storage/' . $item->image) }}" class="h-32 w-full object-cover">
                <div class="absolute inset-0 flex items-center justify-center gap-2 bg-black/50 opacity-0 group-hover:opacity-100 transition">
                    <a href="{{ route('admin.gallery.edit', $item) }}" class="text-xs font-semibold text-white">Edit</a>
                    <form action="{{ route('admin.gallery.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-white">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-6">{{ $items->links() }}</div>
</x-admin-layout>
