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
            <div class="px-6 py-5 text-lg font-bold text-blue-700">{{ config('app.name') }}</div>
            <nav class="flex-1 space-y-1 px-3">
                @foreach ([
                    ['route' => 'admin.dashboard', 'label' => 'Dashboard'],
                    ['route' => 'admin.projects.index', 'label' => 'Projects'],
                    ['route' => 'admin.services.index', 'label' => 'Services'],
                    ['route' => 'admin.gallery.index', 'label' => 'Gallery'],
                    ['route' => 'admin.team.index', 'label' => 'Team'],
                    ['route' => 'admin.testimonials.index', 'label' => 'Testimonials'],
                    ['route' => 'admin.messages.index', 'label' => 'Messages'],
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
