<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SystemSettingsController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'siteName' => old('site_name', Setting::get('site_name', config('app.name', 'My App'))),
            'siteEmail' => old('site_email', Setting::get('site_email', 'info@example.com')),
            'supportPhone' => old('support_phone', Setting::get('support_phone', '')),
            'homepageTitle' => old('homepage_title', Setting::get('homepage_title', 'Welcome to our site')),
            'metaDescription' => old('meta_description', Setting::get('meta_description', 'Delivering next-level Adobe Commerce solutions that boost performance and conversions.')),
            'metaKeywords' => old('meta_keywords', Setting::get('meta_keywords', 'Adobe Commerce, e-commerce, performance, web development, migration')),
            'copyrightText' => old('copyright', Setting::get('copyright', 'Copyright © 2026 Your Company. All rights reserved.')),
            'maintenanceMode' => old('maintenance_mode', Setting::get('maintenance_mode', '0')),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'site_email' => ['required', 'email', 'max:255'],
            'support_phone' => ['nullable', 'string', 'max:50'],
            'homepage_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:255'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'copyright' => ['nullable', 'string', 'max:255'],
        ]);

        $settings = [
            'site_name' => $validated['site_name'],
            'site_email' => $validated['site_email'],
            'support_phone' => $validated['support_phone'] ?? '',
            'homepage_title' => $validated['homepage_title'] ?? '',
            'meta_description' => $validated['meta_description'] ?? '',
            'meta_keywords' => $validated['meta_keywords'] ?? '',
            'copyright' => $validated['copyright'] ?? 'Copyright © 2026 Your Company. All rights reserved.',
            'maintenance_mode' => $request->has('maintenance_mode') ? '1' : '0',
        ];

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }

        return redirect()->route('admin.settings.edit')->with('status', 'System settings updated successfully!');
    }
}
