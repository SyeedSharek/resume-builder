<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class GeneralSettingsController extends Controller
{
    public function index()
    {
        $settings = [
            'site_name'        => Setting::get('site_name', config('app.name')),
            'site_email'       => Setting::get('site_email', 'wrappernetwork@gmail.com'),
            'site_phone'       => Setting::get('site_phone', '+8801340424625'),
            'site_address'     => Setting::get('site_address', 'Mirpur DOHS, Dhaka-1216, Bangladesh'),
            'site_description' => Setting::get('site_description', 'Telent-Hub - AI Resume Builder, Job Marketplace & LMS'),
            'site_logo'        => Setting::get('site_logo'),
            'site_favicon'     => Setting::get('site_favicon'),
            'currency'         => Setting::get('currency', 'USD'),
            'timezone'         => Setting::get('timezone', 'UTC'),
            'date_format'      => Setting::get('date_format', 'Y-m-d'),
        ];

        return view('backend.admin.settings.general.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name'        => 'required|string|max:255',
            'site_email'       => 'required|email|max:255',
            'site_phone'       => 'nullable|string|max:20',
            'site_address'     => 'nullable|string|max:500',
            'site_description' => 'nullable|string|max:1000',
            'site_logo'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'site_favicon'     => 'nullable|image|mimes:ico,png|max:512',
            'currency'         => 'required|string|in:USD,EUR,GBP',
            'timezone'         => 'required|string',
            'date_format'      => 'required|string|in:Y-m-d,m/d/Y,d/m/Y',
        ]);

        $settings = $request->only([
            'site_name', 'site_email', 'site_phone', 'site_address',
            'site_description', 'currency', 'timezone', 'date_format',
        ]);

        // Handle logo upload
        if ($request->hasFile('site_logo')) {
            $logoPath              = $request->file('site_logo')->store('settings', 'public');
            $settings['site_logo'] = $logoPath;
        }

        // Handle favicon upload
        if ($request->hasFile('site_favicon')) {
            $faviconPath              = $request->file('site_favicon')->store('settings', 'public');
            $settings['site_favicon'] = $faviconPath;
        }

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
            Cache::forget("setting_{$key}");
        }

        return redirect()->route('admin.settings.general.index')
            ->with('success', 'General settings updated successfully');
    }
}
