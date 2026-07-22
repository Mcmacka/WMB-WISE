<x-admin-layout>
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Team Members</h1>
        <a href="{{ route('admin.team.create') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">+ Add Member</a>
    </div>

    <div class="mt-6 overflow-hidden rounded-xl border border-slate-100 bg-white">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-500">
                <tr><th class="px-4 py-3">Name</th><th class="px-4 py-3">Role</th><th class="px-4 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($members as $member)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $member->name }}</td>
                        <td class="px-4 py-3">{{ $member->role }}</td>
                        <td class="px-4 py-3 text-right space-x-3">
                            <a href="{{ route('admin.team.edit', $member) }}" class="text-blue-600">Edit</a>
                            <form action="{{ route('admin.team.destroy', $member) }}" method="POST" class="inline" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $members->links() }}</div>
</x-admin-layout>
