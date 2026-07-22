<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $locales = config('translatable.locales', ['en', 'sw', 'fr', 'ar', 'zh']);

        $rules = [
            'client_name' => ['required', 'string', 'max:150'],
            'client_company' => ['nullable', 'string', 'max:150'],
            'client_photo' => ['nullable', 'image', 'max:5120'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'is_active' => ['boolean'],
        ];

        foreach ($locales as $locale) {
            $required = $locale === 'en' ? 'required' : 'nullable';
            $rules["message.$locale"] = [$required, 'string', 'max:1000'];
        }

        return $rules;
    }
}
