<?php

namespace App\Http\Middleware;

use App\Services\LicenseService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckLicense
{
    public function __construct(private LicenseService $licenseService)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (!$this->licenseService->isEnforced()) {
            return $next($request);
        }

        if ($request->is('license/*') || $request->is('up')) {
            return $next($request);
        }

        $status = $this->licenseService->getStatus();

        if (!($status['valid'] ?? false)) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'error' => 'license_required',
                    'reason' => $status['reason'] ?? 'invalid',
                    'machine_id' => $status['machine_id'] ?? $this->licenseService->getMachineId(),
                    'message' => $status['message'] ?? 'Licence invalide ou absente sur ce poste.',
                ], 403);
            }

            return redirect()->route('license.activate');
        }

        return $next($request);
    }
}
