<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckModule
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $moduleName): Response
    {
        $modules = config('tenant.modules');

        if ($modules === null) {
            try {
                $licenseService = app(\App\Services\LicenseService::class);
                $status = $licenseService->checkLicense();
                $modules = $status['modules'] ?? [];
                config(['tenant.modules' => $modules]);
            } catch (\Exception $e) {
                $modules = [];
            }
        }

        // 1. Check license key permission
        $hasLicensePermission = in_array($moduleName, $modules);

        // 2. Check plugin folder status
        $isInstalledAndActive = false;
        try {
            if (class_exists(\Nwidart\Modules\Facades\Module::class)) {
                $isInstalledAndActive = \Nwidart\Modules\Facades\Module::isEnabled($moduleName);
            }
        } catch (\Exception $e) {}

        if (!$hasLicensePermission || !$isInstalledAndActive) {
            abort(403, "El módulo '$moduleName' no está disponible en su plan actual o se encuentra desactivado.");
        }

        return $next($request);
    }
}
