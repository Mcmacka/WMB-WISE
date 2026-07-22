<div x-data="{ open: false }" class="relative">
    <button
        @click="open = !open"
        @click.outside="open = false"
        class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 transition"
        aria-haspopup="true"
        :aria-expanded="open"
    >
        <span>{{ collect($locales)->firstWhere('code', $current)['flag'] ?? '' }}</span>
        <span>{{ strtoupper($current) }}</span>
        <svg class="h-4 w-4 transition" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <div
        x-show="open"
        x-transition
        class="absolute {{ $isRtl ? 'left-0' : 'right-0' }} mt-2 w-40 rounded-lg border border-slate-200 bg-white shadow-lg z-50"
        style="display: none;"
    >
        @foreach ($locales as $locale)
            <a
                href="{{ request()->fullUrlWithQuery(['lang' => $locale['code']]) }}"
                class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-slate-50 {{ $locale['code'] === $current ? 'font-semibold text-blue-600' : 'text-slate-700' }}"
            >
                <span>{{ $locale['flag'] }}</span>
                <span>{{ $locale['label'] }}</span>
            </a>
        @endforeach
    </div>
</div>
