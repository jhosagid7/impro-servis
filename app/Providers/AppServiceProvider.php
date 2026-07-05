<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\Blade::if('module', function ($moduleName) {
            $modules = config('tenant.modules');
            if ($modules === null) {
                try {
                    // Try to resolve modules from licence service if configuration is not loaded yet
                    $licenseService = app(\App\Services\LicenseService::class);
                    $status = $licenseService->checkLicense();
                    $modules = $status['modules'] ?? [];
                    config(['tenant.modules' => $modules]);
                } catch (\Exception $e) {
                    $modules = [];
                }
            }

            // Check license permissions (Virtual pricing activation)
            $hasLicensePermission = in_array($moduleName, $modules);

            // Check physical files state (Plugin folder installed & active)
            $isPhysicallyActive = false;
            try {
                if (class_exists(\Nwidart\Modules\Facades\Module::class)) {
                    $isPhysicallyActive = \Nwidart\Modules\Facades\Module::isEnabled($moduleName);
                }
            } catch (\Exception $e) {}

            return $hasLicensePermission && $isPhysicallyActive;
        });
    }
}
