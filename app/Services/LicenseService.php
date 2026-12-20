<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

class LicenseService
{
    public const TOKEN_PREFIX = 'PARADOU1';

    private static ?string $cachedMachineId = null;

    public function isEnforced(): bool
    {
        return (bool) config('paradou.license_enforced', false);
    }

    public function getLicenseFilePath(): string
    {
        return storage_path('app/license.key');
    }

    public function getPrivateKeyPath(): string
    {
        return storage_path('app/private/license_master_key.secret');
    }

    /**
     * Compute a stable, human-readable hardware Machine ID for this PC (e.g. PRDO-9F3A-4B12-8C01).
     */
    public function getMachineId(): string
    {
        if (self::$cachedMachineId !== null) {
            return self::$cachedMachineId;
        }

        $machineId = Cache::remember('paradou.hardware_machine_id_v1', 3600, function () {
            $parts = $this->collectHardwareIdentifiers();
            $rawSeed = 'PARADOU_POS_HW_V1|' . implode('|', $parts);
            $hash = strtoupper(substr(hash('sha256', $rawSeed), 0, 12));

            return 'PRDO-' . implode('-', str_split($hash, 4));
        });

        self::$cachedMachineId = $machineId;

        return $machineId;
    }

    public function normalizeMachineId(string $machineId): string
    {
        return strtoupper(trim($machineId));
    }

    /**
     * Sign a new offline license token using the private Ed25519 master key.
     */
    public function createLicenseToken(
        string $secretKeyBase64,
        string $machineId,
        string $clientName,
        ?string $expiresAt = null
    ): string {
        $normalizedMachine = $this->normalizeMachineId($machineId);
        if (!preg_match('/^PRDO-[A-F0-9]{4}-[A-F0-9]{4}-[A-F0-9]{4}$/', $normalizedMachine)) {
            throw new \InvalidArgumentException("Format du Code Machine invalide : {$machineId}");
        }

        $secretKey = base64_decode(trim($secretKeyBase64), true);
        if ($secretKey === false || strlen($secretKey) !== SODIUM_CRYPTO_SIGN_SECRETKEYBYTES) {
            throw new \RuntimeException('Clé privée Ed25519 invalide.');
        }

        $payload = [
            'v' => 1,
            'm' => $normalizedMachine,
            'c' => trim($clientName) !== '' ? trim($clientName) : 'Client PARADOU',
            'iat' => now()->toDateString(),
            'exp' => ($expiresAt !== null && trim($expiresAt) !== '') ? Carbon::parse($expiresAt)->toDateString() : null,
        ];

        $payloadJson = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $signature = sodium_crypto_sign_detached($payloadJson, $secretKey);

        return self::TOKEN_PREFIX . '.' . $this->base64UrlEncode($payloadJson) . '.' . $this->base64UrlEncode($signature);
    }

    /**
     * Verify a license token cryptographically against the public key and local Machine ID.
     */
    public function verifyToken(string $token, ?string $expectedMachineId = null): array
    {
        $cleanToken = preg_replace('/\s+/', '', trim($token));
        $segments = explode('.', $cleanToken);

        if (count($segments) !== 3 || $segments[0] !== self::TOKEN_PREFIX) {
            return [
                'valid' => false,
                'reason' => 'malformed',
                'message' => 'Format de clé de licence invalide (doit commencer par PARADOU1.).',
            ];
        }

        $payloadJson = $this->base64UrlDecode($segments[1]);
        $signature = $this->base64UrlDecode($segments[2]);
        $publicKey = base64_decode((string) config('paradou.license_public_key', ''), true);

        if (
            $payloadJson === false
            || $signature === false
            || strlen($signature) !== SODIUM_CRYPTO_SIGN_BYTES
            || $publicKey === false
            || strlen($publicKey) !== SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES
        ) {
            return [
                'valid' => false,
                'reason' => 'signature_invalid',
                'message' => 'Clé de licence corrompue ou non reconnue.',
            ];
        }

        if (!sodium_crypto_sign_verify_detached($signature, $payloadJson, $publicKey)) {
            return [
                'valid' => false,
                'reason' => 'signature_invalid',
                'message' => 'Signature cryptographique de la licence invalide.',
            ];
        }

        $payload = json_decode($payloadJson, true);
        if (!is_array($payload) || empty($payload['m'])) {
            return [
                'valid' => false,
                'reason' => 'malformed_payload',
                'message' => 'Contenu de la licence illisible.',
            ];
        }

        $currentMachineId = $expectedMachineId !== null
            ? $this->normalizeMachineId($expectedMachineId)
            : $this->getMachineId();

        if ($this->normalizeMachineId((string) $payload['m']) !== $currentMachineId) {
            return [
                'valid' => false,
                'reason' => 'machine_mismatch',
                'message' => "Cette licence est liée à un autre ordinateur ({$payload['m']}) et ne peut pas être utilisée sur ce poste ({$currentMachineId}).",
                'licensed_machine' => $payload['m'],
                'current_machine' => $currentMachineId,
            ];
        }

        if (!empty($payload['exp'])) {
            try {
                $expDate = Carbon::parse($payload['exp'])->endOfDay();
                if (now()->gt($expDate)) {
                    return [
                        'valid' => false,
                        'reason' => 'expired',
                        'message' => "Cette licence a expiré le {$payload['exp']}.",
                        'expires_at' => $payload['exp'],
                    ];
                }
            } catch (\Exception $e) {
                return [
                    'valid' => false,
                    'reason' => 'expired',
                    'message' => 'Date d\'expiration de licence invalide.',
                ];
            }
        }

        return [
            'valid' => true,
            'reason' => 'ok',
            'machine_id' => $payload['m'],
            'client_name' => $payload['c'] ?? 'Client PARADOU',
            'issued_at' => $payload['iat'] ?? null,
            'expires_at' => $payload['exp'] ?? null,
            'message' => 'Licence valide et active.',
        ];
    }

    /**
     * Get the activation status of the local installation (fast cached lookup keyed by file contents).
     */
    public function getStatus(): array
    {
        $machineId = $this->getMachineId();
        $path = $this->getLicenseFilePath();

        if (!File::exists($path)) {
            return [
                'valid' => false,
                'reason' => 'missing',
                'machine_id' => $machineId,
                'message' => 'Aucune licence activée sur ce poste.',
            ];
        }

        $rawToken = trim((string) File::get($path));
        if ($rawToken === '') {
            return [
                'valid' => false,
                'reason' => 'missing',
                'machine_id' => $machineId,
                'message' => 'Fichier de licence vide.',
            ];
        }

        $cacheKey = 'paradou.license_verified_' . md5($rawToken . '|' . $machineId);

        return Cache::remember($cacheKey, 300, function () use ($rawToken, $machineId) {
            $result = $this->verifyToken($rawToken, $machineId);
            $result['machine_id'] = $machineId;

            return $result;
        });
    }

    public function isValid(): bool
    {
        if (!$this->isEnforced()) {
            return true;
        }

        return (bool) ($this->getStatus()['valid'] ?? false);
    }

    /**
     * Validate and persist a license key for this machine.
     */
    public function activate(string $token): array
    {
        $cleanToken = preg_replace('/\s+/', '', trim($token));
        $result = $this->verifyToken($cleanToken);

        if (!$result['valid']) {
            return $result;
        }

        $path = $this->getLicenseFilePath();
        File::ensureDirectoryExists(dirname($path));
        File::put($path, $cleanToken . PHP_EOL);

        return $result;
    }

    public function deactivate(): void
    {
        $path = $this->getLicenseFilePath();
        if (File::exists($path)) {
            File::delete($path);
        }
    }

    public static function resetRuntimeCache(): void
    {
        self::$cachedMachineId = null;
        Cache::forget('paradou.hardware_machine_id_v1');
    }

    private function collectHardwareIdentifiers(): array
    {
        $identifiers = [];

        if (PHP_OS_FAMILY === 'Windows') {
            $regOut = @shell_exec('reg query "HKLM\\SOFTWARE\\Microsoft\\Cryptography" /v MachineGuid 2>nul');
            if (is_string($regOut) && preg_match('/MachineGuid\s+REG_\w+\s+([^\r\n]+)/i', $regOut, $m)) {
                $identifiers[] = 'REG:' . trim($m[1]);
            }

            $cimUuid = @shell_exec('powershell -NoProfile -NonInteractive -Command "(Get-CimInstance Win32_ComputerSystemProduct).UUID" 2>nul');
            if (is_string($cimUuid)) {
                $cleanUuid = trim($cimUuid);
                if ($cleanUuid !== '' && stripos($cleanUuid, 'FFFFFFFF') === false) {
                    $identifiers[] = 'BIOS:' . $cleanUuid;
                }
            }
        } elseif (File::exists('/etc/machine-id')) {
            $identifiers[] = 'LINUX:' . trim((string) File::get('/etc/machine-id'));
        }

        if (empty($identifiers)) {
            $identifiers[] = 'HOST:' . php_uname('n') . '|' . PHP_OS_FAMILY;
        }

        return $identifiers;
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $data): string|false
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }

        return base64_decode(strtr($data, '-_', '+/'), true);
    }
}
