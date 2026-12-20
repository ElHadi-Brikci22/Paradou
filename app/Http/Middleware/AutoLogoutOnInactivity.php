<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AutoLogoutOnInactivity
{
    /**
     * Handle an incoming request.
     *
     * Controlled via config('paradou.auto_logout_enabled').
     * Inactivity limits when enabled:
     * - Admin: 2 minutes (120 seconds)
     * - Cashier: 10 minutes (600 seconds)
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!config('paradou.auto_logout_enabled', false) || !Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();
        $maxIdleSeconds = ($user->role === 'admin') ? 120 : 600;
        $roleLabel = ($user->role === 'admin') ? '2 minutes (administrateur)' : '10 minutes (caissier)';

        $lastActivity = session('last_activity_time');
        $currentTime = time();

        if ($lastActivity && ($currentTime - $lastActivity) > $maxIdleSeconds) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'session_expired' => true,
                    'message' => "Session fermée suite à {$roleLabel} d'inactivité.",
                    'redirect' => route('login', ['expired' => 1]),
                ], 401);
            }

            return redirect()->route('login', ['expired' => 1])
                ->with('warning', "Votre session a été fermée automatiquement suite à {$roleLabel} d'inactivité sans mouvement.");
        }

        if (!$request->is('api/pos/ping')) {
            session(['last_activity_time' => $currentTime]);
        }

        return $next($request);
    }
}
