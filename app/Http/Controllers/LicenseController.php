<?php

namespace App\Http\Controllers;

use App\Services\LicenseService;
use Illuminate\Http\Request;

class LicenseController extends Controller
{
    public function __construct(private LicenseService $licenseService)
    {
    }

    public function showActivation()
    {
        $status = $this->licenseService->getStatus();

        return view('license.activate', [
            'machineId' => $status['machine_id'] ?? $this->licenseService->getMachineId(),
            'status' => $status,
            'enforced' => $this->licenseService->isEnforced(),
        ]);
    }

    public function activate(Request $request)
    {
        $rawToken = trim((string) $request->input('license_key', ''));

        if ($request->hasFile('license_file') && $request->file('license_file')->isValid()) {
            $rawToken = trim((string) file_get_contents($request->file('license_file')->getRealPath()));
        }

        if ($rawToken === '') {
            return back()
                ->withErrors(['license_key' => 'Veuillez coller la clé de licence ou sélectionner un fichier .key.'])
                ->withInput();
        }

        $result = $this->licenseService->activate($rawToken);

        if (!($result['valid'] ?? false)) {
            return back()
                ->withErrors(['license_key' => $result['message'] ?? 'Clé de licence invalide pour cet ordinateur.'])
                ->withInput();
        }

        $clientLabel = $result['client_name'] ?? 'ce poste';

        return redirect()
            ->route('login')
            ->with('success', "Licence activée avec succès pour {$clientLabel} !");
    }
}
