<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900" x-data="{ sidebarOpen: false }">

    <div class="flex min-h-screen">
        <aside class="hidden w-64 flex-col border-r border-slate-200 bg-white lg:flex">
            <div class="px-6 py-5 flex items-center gap-3">
                <x-application-logo class="h-10 w-auto text-blue-700" />
                <span class="text-lg font-bold text-blue-700">{{ config('app.name') }}</span>
            </div>
            <nav class="flex-1 space-y-1 px-3">
                @foreach ([
                    ['route' => 'admin.dashboard', 'label' => 'Dashboard'],
                    ['route' => 'admin.projects.index', 'label' => 'Projects'],
                    ['route' => 'admin.services.index', 'label' => 'Services'],
                    ['route' => 'admin.gallery.index', 'label' => 'Gallery'],
                    ['route' => 'admin.team.index', 'label' => 'Team'],
                    ['route' => 'admin.testimonials.index', 'label' => 'Testimonials'],
                    ['route' => 'admin.messages.index', 'label' => 'Messages'],
                    ['route' => 'admin.about.edit', 'label' => 'About Page'],
                    ['route' => 'admin.careers.edit', 'label' => 'Careers Page'],
                    ['route' => 'admin.tools.index', 'label' => 'Our Tools'],
                    ['route' => 'admin.settings.edit', 'label' => 'Settings'],
                ] as $item)
                    <a href="{{ route($item['route']) }}"
                       class="block rounded-lg px-4 py-2 text-sm font-medium {{ request()->routeIs($item['route'].'*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="px-3 pb-5">
                @csrf
                <button type="submit" class="w-full rounded-lg px-4 py-2 text-left text-sm text-slate-500 hover:bg-slate-100">
                    Log out
                </button>
            </form>
        </aside>

        <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-50 lg:hidden">
            <div class="fixed inset-0 bg-black/50" @click="sidebarOpen = false"></div>
            <aside class="relative flex h-full w-72 flex-col border-r border-slate-200 bg-white p-6 shadow-2xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <x-application-logo class="h-10 w-auto text-blue-700" />
                        <span class="text-lg font-bold text-blue-700">{{ config('app.name') }}</span>
                    </div>
                    <button @click="sidebarOpen = false" class="text-slate-600">✕</button>
                </div>
                <nav class="mt-6 flex-1 space-y-1">
                    @foreach ([
                        ['route' => 'admin.dashboard', 'label' => 'Dashboard'],
                        ['route' => 'admin.projects.index', 'label' => 'Projects'],
                        ['route' => 'admin.services.index', 'label' => 'Services'],
                        ['route' => 'admin.gallery.index', 'label' => 'Gallery'],
                        ['route' => 'admin.team.index', 'label' => 'Team'],
                        ['route' => 'admin.testimonials.index', 'label' => 'Testimonials'],
                        ['route' => 'admin.messages.index', 'label' => 'Messages'],
                        ['route' => 'admin.about.edit', 'label' => 'About Page'],
                        ['route' => 'admin.careers.edit', 'label' => 'Careers Page'],
                        ['route' => 'admin.tools.index', 'label' => 'Our Tools'],
                        ['route' => 'admin.settings.edit', 'label' => 'Settings'],
                    ] as $item)
                        <a href="{{ route($item['route']) }}" @click="sidebarOpen = false"
                           class="block rounded-lg px-4 py-2 text-sm font-medium {{ request()->routeIs($item['route'].'*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
                <form method="POST" action="{{ route('logout') }}" class="mt-6">
                    @csrf
                    <button type="submit" class="w-full rounded-lg bg-slate-100 px-4 py-2 text-left text-sm text-slate-700 hover:bg-slate-200">
                        Log out
                    </button>
                </form>
            </aside>
        </div>

        <div class="flex-1">
            <header class="border-b border-slate-200 bg-white px-6 py-4 lg:hidden">
                <button @click="sidebarOpen = !sidebarOpen" class="text-slate-600">☰ Menu</button>
            </header>

            <main class="p-6 lg:p-10">
                @if(session('success'))
                    <div class="mb-6 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">
                        {{ session('success') }}
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

</body>
</html>
