<x-admin-layout>
    <h1 class="text-2xl font-bold">Careers Page</h1>

    <form method="POST" action="{{ route('admin.careers.update') }}" class="mt-6 max-w-2xl space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="text-sm font-medium">Careers Text</label>
            <textarea name="career_text" rows="6" class="mt-1 w-full rounded-lg border-slate-300">{{ $settings['career_text'] ?? '' }}</textarea>
            <p class="text-sm text-slate-500">This text will display on the Careers page.</p>
        </div>

        <button type="submit" class="rounded-lg bg-blue-600 px-6 py-2.5 font-semibold text-white hover:bg-blue-700">Save Careers Page</button>
    </form>
</x-admin-layout>
