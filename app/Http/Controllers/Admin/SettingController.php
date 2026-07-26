<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\SettingsService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(protected SettingsService $settings)
    {
    }

    public function edit(): View
    {
        $settings = Setting::pluck('value', 'key');

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['nullable', 'string', 'max:255'],
            'company_description' => ['nullable', 'string', 'max:1000'],
            'company_address' => ['nullable', 'string', 'max:255'],
            'company_po_box' => ['nullable', 'string', 'max:255'],
            'seo_title' => ['nullable', 'array'],
            'seo_description' => ['nullable', 'array'],
            'facebook_url' => ['nullable', 'url'],
            'twitter_url' => ['nullable', 'url'],
            'linkedin_url' => ['nullable', 'url'],
            'whatsapp_number' => ['nullable', 'string', 'max:20'],
            'contact_email' => ['nullable', 'email'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        $files = array_filter([
            'site_logo' => $request->file('logo'),
        ]);
        unset($validated['logo']);

        $this->settings->update($validated, $files);

        return back()->with('success', 'Settings updated successfully.');
    }

    public function editAbout(): View
    {
        $settings = Setting::pluck('value', 'key');

        return view('admin.about.edit', compact('settings'));
    }

    public function updateAbout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'about_text' => ['nullable', 'string'],
            'about_image' => ['nullable', 'image', 'max:2048'],
        ]);

        $files = array_filter([
            'about_image' => $request->file('about_image'),
        ]);
        unset($validated['about_image']);

        $this->settings->update($validated, $files);

        return back()->with('success', 'About page updated successfully.');
    }

    public function editCareers(): View
    {
        $settings = Setting::pluck('value', 'key');

        return view('admin.careers.edit', compact('settings'));
    }

    public function updateCareers(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'career_text' => ['nullable', 'string'],
        ]);

        $this->settings->update($validated);

        return back()->with('success', 'Careers page updated successfully.');
    }

    public function editTools(): View
    {
        $settings = Setting::pluck('value', 'key');

        return view('admin.tools.edit', compact('settings'));
    }

    public function updateTools(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tools_text' => ['nullable', 'string'],
            'tools_image' => ['nullable', 'image', 'max:2048'],
        ]);

        $files = array_filter([
            'tools_image' => $request->file('tools_image'),
        ]);
        unset($validated['tools_image']);

        $this->settings->update($validated, $files);

        return back()->with('success', 'Our Tools page updated successfully.');
    }
}
