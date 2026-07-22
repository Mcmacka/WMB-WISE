<x-admin-layout>
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Services</h1>
        <a href="{{ route('admin.services.create') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">+ New Service</a>
    </div>

    <div class="mt-6 overflow-hidden rounded-xl border border-slate-100 bg-white">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-500">
                <tr><th class="px-4 py-3">Title</th><th class="px-4 py-3">Active</th><th class="px-4 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($services as $service)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $service->title }}</td>
                        <td class="px-4 py-3">{{ $service->is_active ? 'Yes' : 'No' }}</td>
                        <td class="px-4 py-3 text-right space-x-3">
                            <a href="{{ route('admin.services.edit', $service) }}" class="text-blue-600">Edit</a>
                            <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="inline" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $services->links() }}</div>
</x-admin-layout>
