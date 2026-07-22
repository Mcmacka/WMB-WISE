<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGalleryItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $locales = config('translatable.locales', ['en', 'sw', 'fr', 'ar', 'zh']);

        $rules = [
            'image' => [$this->isMethod('post') ? 'required' : 'nullable', 'image', 'max:5120'],
            'category' => ['nullable', 'string', 'max:100'],
            'order' => ['nullable', 'integer', 'min:0'],
        ];

        foreach ($locales as $locale) {
            $rules["title.$locale"] = ['nullable', 'string', 'max:200'];
        }

        return $rules;
    }
}
