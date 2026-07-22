<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $locales = config('translatable.locales', ['en', 'sw', 'fr', 'ar', 'zh']);
        $serviceId = $this->route('service')?->id;

        $rules = [
            'slug' => ['nullable', 'string', 'max:200', 'unique:services,slug,' . $serviceId],
            'icon' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'max:5120'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ];

        foreach ($locales as $locale) {
            $required = $locale === 'en' ? 'required' : 'nullable';
            $rules["title.$locale"] = [$required, 'string', 'max:200'];
            $rules["summary.$locale"] = [$required, 'string', 'max:500'];
            $rules["description.$locale"] = [$required, 'string'];
        }

        return $rules;
    }
}
