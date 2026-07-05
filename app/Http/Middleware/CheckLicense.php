<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\LicenseService;
use Illuminate\Support\Facades\Schema;

class CheckLicense
{
    protected $licenseService;

    public function __construct(LicenseService $licenseService)
    {
        $this->licenseService = $licenseService;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip license check if database table is not migrated yet
        try {
            if (!Schema::hasTable('licenses')) {
                return $next($request);
            }
        } catch (\Exception $e) {
            return $next($request);
        }

        // Allow access to license activation/status routes to prevent infinite loops
        if ($request->routeIs('license.*')) {
            return $next($request);
        }

        $status = $this->licenseService->checkLicense();

        if ($status['status'] !== 'active') {
            return redirect()->route('license.expired');
        }

        // Share days remaining with views
        \Illuminate\Support\Facades\View::share('license_days_remaining', $status['days_remaining']);

        // Save modules and dynamic settings globally for this request
        config(['tenant.modules' => $status['modules'] ?? []]);
        config(['tenant.max_devices' => $status['max_devices'] ?? 1]);
        config(['tenant.license_type' => $status['type'] ?? 'DESCONOCIDO']);

        return $next($request);
    }
}
