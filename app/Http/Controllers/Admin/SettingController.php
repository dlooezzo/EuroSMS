<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $settings = Setting::pluck('value', 'key');

        return view('admin.settings', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'website_name' => ['nullable', 'string', 'max:100'],
            'website_description' => ['nullable', 'string', 'max:500'],
            'contact_email' => ['nullable', 'email'],
            'primary_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'secondary_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'auto_message_generation' => ['sometimes', 'boolean'],
            'message_min_interval' => ['nullable', 'integer', 'min:5', 'max:3600'],
            'message_max_interval' => ['nullable', 'integer', 'min:5', 'max:3600'],
            'message_retention_days' => ['nullable', 'integer', 'min:1', 'max:365'],
        ]);
        $data['auto_message_generation'] = $request->boolean('auto_message_generation');

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
            Cache::forget("setting.{$key}");
            Cache::forget("settings.{$key}");
        }

        Cache::forget('settings.auto_message_generation');
        Cache::forget('settings.all');

        return redirect()->route('admin.settings.edit')->with('success', 'Settings saved.');
    }
}
