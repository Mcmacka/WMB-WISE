<x-admin-layout>
    <div class="max-w-3xl">
        <h1 class="text-2xl font-bold">Edit Tool</h1>

        <form action="{{ route('admin.tools.update', $tool) }}" method="POST" class="mt-6 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-700">Title</label>
                <input name="title" value="{{ old('title', $tool->title) }}" class="mt-2 block w-full rounded-lg border border-slate-300 px-4 py-2" />
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Description</label>
                <textarea name="description" rows="5" class="mt-2 block w-full rounded-lg border border-slate-300 px-4 py-2">{{ old('description', $tool->description) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Tool Image</label>
                @if ($tool->image)
                    <img src="{{ asset('storage/' . $tool->image) }}" alt="{{ $tool->title }}" class="mt-2 h-40 w-full rounded-3xl object-cover" />
                @endif
                <input name="image" type="file" accept="image/*" class="mt-4 block w-full rounded-lg border border-slate-300 px-4 py-2" />
                <p class="mt-2 text-sm text-slate-500">Select a new image to replace the current one, or leave it unchanged.</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Order</label>
                    <input name="order" type="number" value="{{ old('order', $tool->order) }}" class="mt-2 block w-full rounded-lg border border-slate-300 px-4 py-2" />
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700">Active</label>
                    <select name="is_active" class="mt-2 block w-full rounded-lg border border-slate-300 px-4 py-2">
                        <option value="1" {{ old('is_active', $tool->is_active) ? 'selected' : '' }}>Yes</option>
                        <option value="0" {{ !old('is_active', $tool->is_active) ? 'selected' : '' }}>No</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Update Tool</button>
                <a href="{{ route('admin.tools.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Cancel</a>
            </div>
        </form>
    </div>
</x-admin-layout>
