<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;

class TicketSettingsService
{
    protected static string $settingsFile = 'ticket_settings.json';

    public static function getFilePath(): string
    {
        return storage_path('app/' . static::$settingsFile);
    }

    public static function getDefaultConditions(): string
    {
        return "CONDITIONS: Veuillez conserver ce ticket pour le retrait. Tout article non retiré après 30 jours n'est plus garanti. Le pressing n'est pas responsable des boutons fragiles, fermetures et décolorations naturelles.";
    }

    public static function getDefaultFooterMessage(): string
    {
        return "*** MERCI DE VOTRE VISITE ***";
    }

    public static function getAll(): array
    {
        return Cache::remember('ticket_settings_data', 3600, function () {
            $path = static::getFilePath();
            if (File::exists($path)) {
                $decoded = json_decode(File::get($path), true);
                if (is_array($decoded)) {
                    return [
                        'conditions' => !empty($decoded['conditions']) ? trim($decoded['conditions']) : static::getDefaultConditions(),
                        'footer_message' => isset($decoded['footer_message']) ? trim($decoded['footer_message']) : static::getDefaultFooterMessage(),
                    ];
                }
            }
            return [
                'conditions' => static::getDefaultConditions(),
                'footer_message' => static::getDefaultFooterMessage(),
            ];
        });
    }

    public static function getConditions(): string
    {
        return static::getAll()['conditions'];
    }

    public static function getFooterMessage(): string
    {
        return static::getAll()['footer_message'];
    }

    public static function save(array $data): array
    {
        $path = static::getFilePath();
        $dir = dirname($path);
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true, true);
        }

        $conditions = isset($data['conditions']) && trim($data['conditions']) !== '' 
            ? trim($data['conditions']) 
            : static::getDefaultConditions();

        $footerMessage = isset($data['footer_message']) && trim($data['footer_message']) !== ''
            ? trim($data['footer_message'])
            : static::getDefaultFooterMessage();

        $settings = [
            'conditions' => $conditions,
            'footer_message' => $footerMessage,
            'updated_at' => now()->toIso8601String(),
        ];

        File::put($path, json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        Cache::forget('ticket_settings_data');

        return $settings;
    }
}
