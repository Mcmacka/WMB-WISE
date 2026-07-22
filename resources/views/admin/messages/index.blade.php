<x-admin-layout>
    <h1 class="text-2xl font-bold">Messages</h1>

    <div class="mt-6 overflow-hidden rounded-xl border border-slate-100 bg-white">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-500">
                <tr><th class="px-4 py-3">Name</th><th class="px-4 py-3">Email</th><th class="px-4 py-3">Received</th><th class="px-4 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($messages as $m)
                    <tr class="{{ $m->is_read ? '' : 'bg-blue-50/40 font-medium' }}">
                        <td class="px-4 py-3">{{ $m->name }}</td>
                        <td class="px-4 py-3">{{ $m->email }}</td>
                        <td class="px-4 py-3">{{ $m->created_at->diffForHumans() }}</td>
                        <td class="px-4 py-3 text-right space-x-3">
                            <a href="{{ route('admin.messages.show', $m) }}" class="text-blue-600">View</a>
                            <form action="{{ route('admin.messages.destroy', $m) }}" method="POST" class="inline" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
</x-admin-layout>
