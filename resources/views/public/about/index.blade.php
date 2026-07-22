<x-app-layout>
    <section class="mx-auto max-w-4xl px-4 py-16 lg:px-8">
        <h1 class="text-3xl font-bold">{{ __('nav.about') }}</h1>
        <div class="prose mt-8 max-w-none leading-relaxed text-slate-600">
            <p>
                {{-- Replace with content from Setting::get('about_text', '', app()->getLocale())
                     or a dedicated translatable "Page" model if more CMS pages are needed. --}}
            </p>
        </div>
    </section>
</x-app-layout>
