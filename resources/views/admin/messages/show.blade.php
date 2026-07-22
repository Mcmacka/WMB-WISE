<x-admin-layout>
    <a href="{{ route('admin.messages.index') }}" class="text-sm text-blue-600">&larr; Back to Messages</a>

    <div class="mt-4 max-w-2xl rounded-xl border border-slate-100 bg-white p-6">
        <h1 class="text-xl font-bold">{{ $message->subject ?: 'No subject' }}</h1>
        <dl class="mt-4 space-y-2 text-sm">
            <div><dt class="inline text-slate-400">From:</dt> <dd class="inline font-medium">{{ $message->name }} ({{ $message->email }})</dd></div>
            <div><dt class="inline text-slate-400">Phone:</dt> <dd class="inline font-medium">{{ $message->phone ?? '—' }}</dd></div>
            <div><dt class="inline text-slate-400">Received:</dt> <dd class="inline font-medium">{{ $message->created_at->format('d M Y, H:i') }}</dd></div>
        </dl>
        <p class="mt-6 whitespace-pre-line leading-relaxed text-slate-700">{{ $message->message }}</p>

        <a href="mailto:{{ $message->email }}" class="mt-6 inline-block rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-700">
            Reply via Email
        </a>
    </div>
</x-admin-layout>
