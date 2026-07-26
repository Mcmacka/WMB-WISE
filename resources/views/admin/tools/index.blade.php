<x-admin-layout>
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Our Tools</h1>
        <a href="{{ route('admin.tools.create') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">+ New Tool</a>
    </div>

    <div class="mt-6 overflow-hidden rounded-xl border border-slate-100 bg-white">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-500">
                <tr>
                    <th class="px-4 py-3">Title</th>
                    <th class="px-4 py-3">Active</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($tools as $tool)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $tool->title }}</td>
                        <td class="px-4 py-3">{{ $tool->is_active ? 'Yes' : 'No' }}</td>
                        <td class="px-4 py-3 text-right space-x-3">
                            <a href="{{ route('admin.tools.edit', $tool) }}" class="text-blue-600">Edit</a>
                            <form action="{{ route('admin.tools.destroy', $tool) }}" method="POST" class="inline" onsubmit="return confirm('Delete this tool?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $tools->links() }}</div>
</x-admin-layout>
