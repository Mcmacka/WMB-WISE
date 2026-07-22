<?php

// Add these two lines inside the array returned by config/app.php
// (Laravel 12's default config/app.php already has 'locale' and
// 'fallback_locale' — just add 'available_locales' below them).

return [
    // ...existing Laravel 12 app.php content...

    'locale' => env('APP_LOCALE', 'en'),
    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    'available_locales' => ['en', 'sw', 'fr', 'ar', 'zh'],
];
