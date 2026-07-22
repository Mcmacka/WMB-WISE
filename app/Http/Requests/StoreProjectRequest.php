<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $locales = config('translatable.locales', ['en', 'sw', 'fr', 'ar', 'zh']);
        $projectId = $this->route('project')?->id;

        $rules = [
            'slug' => ['nullable', 'string', 'max:200', 'unique:projects,slug,' . $projectId],
            'client' => ['nullable', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'status' => ['required', 'in:ongoing,completed,planned'],
            'is_featured' => ['boolean'],
            'started_at' => ['nullable', 'date'],
            'completed_at' => ['nullable', 'date', 'after_or_equal:started_at'],
            'cover' => ['nullable', 'image', 'max:5120'],
            'gallery.*' => ['nullable', 'image', 'max:5120'],
        ];

        foreach ($locales as $locale) {
            $rules["title.$locale"] = $locale === 'en' ? ['required', 'string', 'max:200'] : ['nullable', 'string', 'max:200'];
            $rules["description.$locale"] = $locale === 'en' ? ['required', 'string'] : ['nullable', 'string'];
        }

        return $rules;
    }
}
