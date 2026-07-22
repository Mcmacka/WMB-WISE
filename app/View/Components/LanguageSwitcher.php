<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class LanguageSwitcher extends Component
{
    public array $locales;
    public string $current;
    public bool $isRtl;

    protected array $labels = [
        'en' => ['label' => 'English', 'flag' => '🇬🇧'],
        'sw' => ['label' => 'Kiswahili', 'flag' => '🇹🇿'],
        'fr' => ['label' => 'Français', 'flag' => '🇫🇷'],
        'ar' => ['label' => 'العربية', 'flag' => '🇸🇦'],
        'zh' => ['label' => '中文', 'flag' => '🇨🇳'],
    ];

    public function __construct()
    {
        $available = config('app.available_locales', ['en', 'sw', 'fr', 'ar', 'zh']);
        $this->current = app()->getLocale();
        $this->isRtl = $this->current === 'ar';

        $this->locales = collect($available)
            ->map(fn ($code) => array_merge(['code' => $code], $this->labels[$code] ?? ['label' => strtoupper($code), 'flag' => '']))
            ->all();
    }

    public function render(): View
    {
        return view('components.language-switcher');
    }
}
