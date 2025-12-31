<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;

class LoadSettings
{
    public function handle(Request $request, Closure $next)
    {
        $settings = Cache::remember('all_settings', 3600, function () {
            return Setting::pluck('value', 'key')->toArray();
        });

        View::share('globalSettings', $settings);

        return $next($request);
    }
}