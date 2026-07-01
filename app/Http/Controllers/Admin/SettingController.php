<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        // Sanitize URLs before validation
        if ($request->filled('facebook_url')) {
            $facebook = $request->input('facebook_url');
            if (!preg_match("~^(?:f|ht)tps?://~i", $facebook)) {
                $request->merge(['facebook_url' => 'https://' . $facebook]);
            }
        }
        if ($request->filled('instagram_url')) {
            $instagram = $request->input('instagram_url');
            if (!preg_match("~^(?:f|ht)tps?://~i", $instagram)) {
                $request->merge(['instagram_url' => 'https://' . $instagram]);
            }
        }

        $request->validate([
            'site_name' => 'required|string|max:255',
            'site_slogan' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'contact_address' => 'nullable|string|max:500',
            'facebook_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'site_logo' => 'nullable|image|max:2048',
            'site_favicon' => 'nullable|image|max:1024',
        ]);

        $keys = [
            'site_name',
            'site_slogan',
            'contact_email',
            'contact_phone',
            'contact_address',
            'facebook_url',
            'instagram_url',
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                Setting::set($key, $request->get($key));
            }
        }

        // Handle site_logo file upload
        if ($request->hasFile('site_logo')) {
            $path = $request->file('site_logo')->store('settings', 'public');
            $oldValue = Setting::get('site_logo');
            if ($oldValue) {
                Storage::disk('public')->delete($oldValue);
            }
            Setting::set('site_logo', $path);
        }

        // Handle site_favicon file upload
        if ($request->hasFile('site_favicon')) {
            $path = $request->file('site_favicon')->store('settings', 'public');
            $oldValue = Setting::get('site_favicon');
            if ($oldValue) {
                Storage::disk('public')->delete($oldValue);
            }
            Setting::set('site_favicon', $path);
        }

        return redirect()->back()->with('success', 'Đã cập nhật cấu hình hệ thống!');
    }
}
