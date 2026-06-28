<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::CheckSetting();

        return view('dashboard.settings.index', compact('setting'));
    }

    public function update(Request $request, Setting $setting)
    {
        $request->validate([
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'favicon' => 'nullable|image|mimes:jpg,jpeg,png,webp,ico|max:2048',
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'facebook' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
            'youtube' => 'nullable|string|max:255',
            'tiktok' => 'nullable|string|max:255',
        ]);

        $data = $request->only([
            'name',
            'description',
            'email',
            'phone',
            'address',
            'facebook',
            'twitter',
            'instagram',
            'youtube',
            'tiktok',
        ]);

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('uploads/settings', 'public');
            $data['logo'] = 'storage/' . $path;
        }

        if ($request->hasFile('favicon')) {
            $path = $request->file('favicon')->store('uploads/settings', 'public');
            $data['favicon'] = 'storage/' . $path;
        }

        $setting->update($data);

        return redirect()
            ->route('dashboard.settings.index')
            ->with('success', 'Settings updated successfully');
    }
}