@php
    $logo = \App\Models\Setting::get('site_logo');
    $defaultLogo = 'images/circular-emblem-logo-for-a-construction-company-na.svg';
@endphp

<img src="{{ asset('storage/' . ($logo ?? $defaultLogo)) }}"
     alt="{{ config('app.name') }} logo"
     {{ $attributes->merge(['class' => 'block h-9 w-auto']) }} />
