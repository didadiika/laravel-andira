<?php

namespace App\Http\Middleware;

use App\Support\Langganan;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mode perawatan (sistem_setting.maintenance = 'On').
 * Superadmin tetap bisa masuk lewat /login-super.
 */
class CekMaintenance
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Langganan::maintenanceAktif() && ! Auth::user()?->isSuperadmin()) {
            if (Auth::check()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            return redirect()->route('maintenance');
        }

        return $next($request);
    }
}
