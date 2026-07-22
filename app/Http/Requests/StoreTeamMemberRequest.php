<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTeamMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $locales = config('translatable.locales', ['en', 'sw', 'fr', 'ar', 'zh']);

        $rules = [
            'name' => ['required', 'string', 'max:150'],
            'photo' => ['nullable', 'image', 'max:5120'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ];

        foreach ($locales as $locale) {
            $required = $locale === 'en' ? 'required' : 'nullable';
            $rules["role.$locale"] = [$required, 'string', 'max:150'];
            $rules["bio.$locale"] = ['nullable', 'string', 'max:2000'];
        }

        return $rules;
    }
}
