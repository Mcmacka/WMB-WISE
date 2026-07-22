<x-admin-layout>

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="font-mono text-xs uppercase tracking-wider text-steel">{{ now()->format('l, d M Y') }}</p>
            <h1 class="mt-1 font-display text-2xl font-semibold text-ink">Dashboard</h1>
        </div>
    </div>

    {{-- Stat cards --}}
    <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['label' => 'Total Projects', 'value' => $summary['total_projects'], 'href' => route('admin.projects.index')],
            ['label' => 'Total Services', 'value' => $summary['total_services'], 'href' => route('admin.services.index')],
            ['label' => 'Team Members', 'value' => $summary['total_team_members'], 'href' => route('admin.team.index')],
            ['label' => 'Unread Messages', 'value' => $summary['unread_messages'], 'href' => route('admin.messages.index'), 'alert' => $summary['unread_messages'] > 0],
        ] as $card)
            <a href="{{ $card['href'] }}" class="group relative border border-slate-200 bg-white p-6 transition hover:border-blueprint-line hover:shadow-md">
                @if(!empty($card['alert']))
                    <span class="absolute right-4 top-4 h-2 w-2 rounded-full bg-signal"></span>
                @endif
                <div class="font-mono text-3xl font-medium text-ink">{{ $card['value'] }}</div>
                <div class="mt-1 text-sm text-steel">{{ $card['label'] }}</div>
                <span class="mt-3 block font-mono text-xs uppercase tracking-wide text-blueprint opacity-0 transition group-hover:opacity-100">View →</span>
            </a>
        @endforeach
    </div>

    {{-- Project status breakdown bar --}}
    @php $totalStatus = max(array_sum($statusBreakdown), 1); @endphp
    <div class="mt-8 border border-slate-200 bg-white p-6">
        <div class="flex items-center justify-between">
            <h2 class="font-display font-semibold text-ink">Projects by Status</h2>
            <span class="font-mono text-xs text-steel">{{ array_sum($statusBreakdown) }} total</span>
        </div>

        <div class="mt-4 flex h-3 w-full overflow-hidden rounded-full bg-slate-100">
            <div class="bg-emerald-500" style="width: {{ $statusBreakdown['completed'] / $totalStatus * 100 }}%"></div>
            <div class="bg-signal" style="width: {{ $statusBreakdown['ongoing'] / $totalStatus * 100 }}%"></div>
            <div class="bg-slate-300" style="width: {{ $statusBreakdown['planned'] / $totalStatus * 100 }}%"></div>
        </div>

        <div class="mt-4 flex flex-wrap gap-6 font-mono text-xs text-steel">
            <span class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-emerald-500"></span> Completed — {{ $statusBreakdown['completed'] }}</span>
            <span class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-signal"></span> Ongoing — {{ $statusBreakdown['ongoing'] }}</span>
            <span class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-slate-300"></span> Planned — {{ $statusBreakdown['planned'] }}</span>
        </div>
    </div>

    {{-- Recent activity --}}
    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <div class="border border-slate-200 bg-white">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 class="font-display font-semibold text-ink">Recent Messages</h2>
                <a href="{{ route('admin.messages.index') }}" class="font-mono text-xs uppercase text-blueprint hover:text-signal">View all</a>
            </div>
            <ul class="divide-y divide-slate-100">
                @forelse ($recentMessages as $m)
                    <li>
                        <a href="{{ route('admin.messages.show', $m) }}" class="flex items-center justify-between px-5 py-3.5 text-sm hover:bg-paper transition">
                            <span class="{{ $m->is_read ? 'text-ink' : 'font-semibold text-ink' }}">
                                {{ $m->name }} — <span class="text-steel font-normal">{{ Str::limit($m->message, 36) }}</span>
                            </span>
                            <span class="shrink-0 font-mono text-xs text-steel">{{ $m->created_at->diffForHumans(null, true) }}</span>
                        </a>
                    </li>
                @empty
                    <li class="px-5 py-6 text-center text-sm text-steel">No messages yet.</li>
                @endforelse
            </ul>
        </div>

        <div class="border border-slate-200 bg-white">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 class="font-display font-semibold text-ink">Recent Projects</h2>
                <a href="{{ route('admin.projects.index') }}" class="font-mono text-xs uppercase text-blueprint hover:text-signal">View all</a>
            </div>
            <ul class="divide-y divide-slate-100">
                @forelse ($recentProjects as $p)
                    <li>
                        <a href="{{ route('admin.projects.edit', $p) }}" class="flex items-center justify-between px-5 py-3.5 text-sm hover:bg-paper transition">
                            <span class="text-ink">{{ $p->title }}</span>
                            <span class="shrink-0 font-mono text-xs uppercase
                                {{ $p->status === 'completed' ? 'text-emerald-600' : ($p->status === 'ongoing' ? 'text-signal' : 'text-steel') }}">
                                {{ $p->status }}
                            </span>
                        </a>
                    </li>
                @empty
                    <li class="px-5 py-6 text-center text-sm text-steel">No projects yet.</li>
                @endforelse
            </ul>
        </div>
    </div>

</x-admin-layout>
