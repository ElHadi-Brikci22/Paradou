<?php

namespace App\Console\Commands;

use App\Services\LicenseService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class IssueLicenseCommand extends Command
{
    protected $signature = 'license:issue
                            {--machine= : Code Machine du PC client (ex: PRDO-9F3A-4B12-8C01)}
                            {--client= : Nom du pressing ou du client}
                            {--days= : Duree de validite en jours (laisser vide pour illimitee)}
                            {--out= : Chemin optionnel du fichier .key a generer}';

    protected $description = 'Génère une clé de licence hors-ligne signée (Ed25519) pour un PC client PARADOU POS.';

    public function handle(LicenseService $licenseService): int
    {
        $secretPath = $licenseService->getPrivateKeyPath();
        if (!File::exists($secretPath)) {
            $this->error("Clé privée maître introuvable : {$secretPath}");
            return self::FAILURE;
        }

        $secretKey = trim((string) File::get($secretPath));

        $machineId = (string) ($this->option('machine') ?? '');
        if (trim($machineId) === '') {
            $this->line('Code Machine de CE PC actuel : <info>' . $licenseService->getMachineId() . '</info>');
            $machineId = (string) $this->ask('Entrez le Code Machine affiché sur le PC du client (ex: PRDO-XXXX-XXXX-XXXX)');
        }

        $clientName = (string) ($this->option('client') ?? '');
        if (trim($clientName) === '') {
            $clientName = (string) $this->ask('Nom du client / pressing', 'Client PARADOU');
        }

        $daysOpt = $this->option('days');
        if ($daysOpt === null && $this->input->isInteractive()) {
            $daysInput = $this->ask('Durée de validité en jours (Entrée pour licence illimitée)', '');
            $daysOpt = trim((string) $daysInput) !== '' ? $daysInput : null;
        }

        $expiresAt = null;
        if ($daysOpt !== null && trim((string) $daysOpt) !== '') {
            $days = intval($daysOpt);
            if ($days <= 0) {
                $this->error('La durée en jours doit être supérieure à 0.');
                return self::FAILURE;
            }
            $expiresAt = now()->addDays($days)->toDateString();
        }

        try {
            $token = $licenseService->createLicenseToken($secretKey, $machineId, $clientName, $expiresAt);
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        }

        $outPath = $this->option('out');
        if (empty($outPath)) {
            $dir = base_path('licences_clients');
            File::ensureDirectoryExists($dir);
            $safeName = Str::slug($clientName) ?: 'client';
            $normalizedMachine = $licenseService->normalizeMachineId($machineId);
            $outPath = $dir . DIRECTORY_SEPARATOR . "{$safeName}_{$normalizedMachine}.key";
        }

        File::ensureDirectoryExists(dirname($outPath));
        File::put($outPath, $token . PHP_EOL);

        $this->newLine();
        $this->info('====================================================================');
        $this->info('  CLÉ DE LICENCE HORS-LIGNE GÉNÉRÉE AVEC SUCCÈS');
        $this->info('====================================================================');
        $this->line("Client       : <comment>{$clientName}</comment>");
        $this->line('Code Machine : <comment>' . $licenseService->normalizeMachineId($machineId) . '</comment>');
        $this->line('Expiration   : <comment>' . ($expiresAt ?? 'Illimitée (à vie)') . '</comment>');
        $this->line("Fichier .key : <comment>{$outPath}</comment>");
        $this->newLine();
        $this->line('<fg=cyan>Clé à copier-coller sur l\'écran d\'activation du client :</>');
        $this->line($token);
        $this->newLine();

        return self::SUCCESS;
    }
}
