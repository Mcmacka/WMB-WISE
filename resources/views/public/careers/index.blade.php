<x-app-layout>
    @php
        $careerText = \App\Models\Setting::get('career_text') ?? 'Join our team of engineers, designers, and project specialists in building infrastructure that supports growth across Tanzania and the region. We are always looking for driven professionals who value quality, collaboration, and practical engineering solutions.';
    @endphp

    <section class="mx-auto max-w-6xl px-4 py-16 lg:px-8">
        <h1 class="text-3xl font-bold">Careers</h1>

        <div class="mt-8 space-y-6 text-slate-300">
            <p class="max-w-3xl leading-8">{{ $careerText }}</p>

            <div class="grid gap-6 lg:grid-cols-2">
                <div class="rounded-3xl border border-slate-700 bg-slate-900/80 p-6">
                    <h2 class="text-xl font-semibold text-white">Current Openings</h2>
                    <ul class="mt-4 space-y-3 text-slate-400 list-disc list-inside">
                        <li>Structural Engineer</li>
                        <li>Civil Site Engineer</li>
                        <li>Project Coordinator</li>
                        <li>Drafting Technician</li>
                    </ul>
                </div>

                <div class="rounded-3xl border border-slate-700 bg-slate-900/80 p-6">
                    <h2 class="text-xl font-semibold text-white">Why Work With Us?</h2>
                    <ul class="mt-4 space-y-3 text-slate-400 list-disc list-inside">
                        <li>Competitive compensation and career growth</li>
                        <li>Mentorship from experienced engineering leaders</li>
                        <li>Projects that shape communities and infrastructure</li>
                        <li>Supportive environment for continuous learning</li>
                    </ul>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-700 bg-slate-900/80 p-6">
                <h2 class="text-xl font-semibold text-white">Apply</h2>
                <p class="mt-3 text-slate-400">Send your CV and a short introduction to <a href="mailto:careers@company.co.tz" class="text-blue-400 underline">careers@company.co.tz</a>. Please include your experience, preferred role, and why you want to join our team.</p>
            </div>
        </div>
    </section>
</x-app-layout>
