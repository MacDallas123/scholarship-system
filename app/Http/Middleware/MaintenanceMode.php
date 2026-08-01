<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class MaintenanceMode
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $maintenance = Setting::where('key', 'maintenance_mode')->first();

        if ($maintenance && $maintenance->value == true) {
            // Allow admins to access during maintenance
            if (!Auth::check() || !Auth::user()->isAdmin()) {
                return response()->view('maintenance', [], 503);
            }
        }

        return $next($request);
    }
}