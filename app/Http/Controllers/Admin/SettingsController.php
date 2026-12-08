<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Settings;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function edit(Settings $settings)
    {
        return view('admin.settings', ['schema' => Settings::schema(), 'values' => $settings->all()]);
    }

    public function update(Request $request, Settings $settings)
    {
        $rules = [];
        foreach (Settings::schema() as $group) {
            foreach ($group as $key => [$label, $type]) {
                $rules[$key] = match ($type) {
                    'email' => ['nullable', 'email', 'max:190'],
                    'url' => ['nullable', 'url', 'max:255'],
                    'color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
                    'textarea' => ['nullable', 'string', 'max:2000'],
                    default => ['nullable', 'string', 'max:255'],
                };
            }
        }
        $rules['order_checkout_url'][] = 'regex:#^https?://#';
        $rules['whatsapp'][] = 'regex:/^\d{6,20}$/';
        $rules['currency'][] = 'regex:/^[A-Za-z]{3}$/';

        $settings->put($request->validate($rules));

        return back()->with('status', 'Settings saved.');
    }
}
