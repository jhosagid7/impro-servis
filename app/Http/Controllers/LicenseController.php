<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\LicenseService;

class LicenseController extends Controller
{
    protected $licenseService;

    public function __construct(LicenseService $licenseService)
    {
        $this->licenseService = $licenseService;
    }

    /**
     * Show the expired / inactive license screen.
     */
    public function expired()
    {
        $clientId = $this->licenseService->getClientId();
        return view('license.expired', compact('clientId'));
    }

    /**
     * Handle the activation key submission.
     */
    public function activate(Request $request)
    {
        $request->validate([
            'license_key' => 'required|string',
        ]);

        $success = $this->licenseService->activateLicense($request->license_key);

        if ($success) {
            return redirect()->route('dashboard')->with('success', 'Licencia activada correctamente.');
        }

        return back()->with('error', 'El código de activación no es válido para este servidor o está corrupto.');
    }
}
