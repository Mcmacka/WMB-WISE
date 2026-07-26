<x-admin-layout>
    <div class="max-w-3xl">
        <h1 class="text-2xl font-bold">Add New Tool</h1>

        <form action="{{ route('admin.tools.store') }}" method="POST" class="mt-6 space-y-6" enctype="multipart/form-data">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700">Title</label>
                <input name="title" value="{{ old('title') }}" class="mt-2 block w-full rounded-lg border border-slate-300 px-4 py-2" />
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Description</label>
                <textarea name="description" rows="5" class="mt-2 block w-full rounded-lg border border-slate-300 px-4 py-2">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Tool Image</label>
                <input name="image" type="file" accept="image/*" class="mt-2 block w-full rounded-lg border border-slate-300 px-4 py-2" />
                <p class="mt-2 text-sm text-slate-500">Upload an image that will appear on the tools page.</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Order</label>
                    <input name="order" type="number" value="{{ old('order', 0) }}" class="mt-2 block w-full rounded-lg border border-slate-300 px-4 py-2" />
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700">Active</label>
                    <select name="is_active" class="mt-2 block w-full rounded-lg border border-slate-300 px-4 py-2">
                        <option value="1" selected>Yes</option>
                        <option value="0">No</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Save Tool</button>
                <a href="{{ route('admin.tools.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Cancel</a>
            </div>
        </form>
    </div>
</x-admin-layout>
