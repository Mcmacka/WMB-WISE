<?php

namespace App\Services;

use App\Models\Setting;

class SettingsService
{
    public function __construct(protected ImageOptimizationService $images)
    {
    }

    /**
     * Persist a batch of key => value settings. Handles a logo file upload
     * specially if present under the 'logo' key of $files.
     */
    public function update(array $values, array $files = []): void
    {
        foreach ($files as $key => $file) {
            $values[$key] = $this->images->store($file, 'settings', maxWidth: 600);
        }

        foreach ($values as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
