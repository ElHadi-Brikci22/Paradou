<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class RubricsService
{
    public const DEFAULT_COLORS = [
        'argent', 'azur', 'beige', 'blanc', 'blanc cassé', 'bleu', 'bleu ciel',
        'bleu marine', 'bleu turquoise', 'blond', 'blond vénitien', 'bordeaux', 'brun', 'châtain', 'écru', 'fauve',
        'fushia', 'grenat', 'gris', 'indigo', 'ivoire', 'jaune', 'kaki', 'marron', 'mauve', 'noir', 'or',
        'orange', 'rose', 'rouge', 'saumon', 'sépia', 'vert', 'vert eau', 'vert émeraude', 'vert olive', 'vert pistache', 'violet',
    ];

    public const DEFAULT_DEFECTS = [
        'Bouton Brisé', 'Bouton Manquant', 'Bulle', 'Col Déchiré', 'Déchiré',
        'Délavé', 'Manchette Déchirée', 'Marque de Repassage', 'Repassage Service',
        'Tissu Boulochage', 'Trou',
    ];

    public const DEFAULT_STAINS = [
        'Aliments', 'Alcool', 'Biro', 'Boue', 'Café', 'Couleur Purge',
        'Collier Souillée', 'Eau de Javel', 'EncreGraisse', 'Maquillage',
        'Moisissure', 'Parfum', 'Peinture', 'Pétrole', 'Rouille', 'Col souillé',
        'Sang', 'Transpiration', 'Vin',
    ];

    public const DEFAULT_PATTERNS = [
        'A carreaux', 'A rayures', 'Bi color', 'Florale', 'Moucheté', 'Pied de poule',
    ];

    public function getDbPath(): string
    {
        $legacyDir = config('paradou.legacy_source_dir');
        if (!empty($legacyDir)) {
            $primary = rtrim($legacyDir, '/\\') . '/db';
            if (File::isDirectory($primary)) {
                return $primary;
            }
        }

        $fallback = storage_path('app/db');
        File::ensureDirectoryExists($fallback);
        return $fallback;
    }

    public function getMenuPath(): string
    {
        $legacyDir = config('paradou.legacy_source_dir');
        if (!empty($legacyDir)) {
            $primary = rtrim($legacyDir, '/\\') . '/Menu/0/2';
            if (File::isDirectory($primary)) {
                return $primary;
            }
        }

        $fallback = storage_path('app/Menu/0/2');
        File::ensureDirectoryExists($fallback);
        return $fallback;
    }

    public function getColors(bool $cached = true): array
    {
        return $this->loadDictionary('Couleur.db', self::DEFAULT_COLORS, $cached);
    }

    public function getDefects(bool $cached = true): array
    {
        return $this->loadDictionary('Defauts.db', self::DEFAULT_DEFECTS, $cached);
    }

    public function getStains(bool $cached = true): array
    {
        return $this->loadDictionary('Taches.db', self::DEFAULT_STAINS, $cached);
    }

    public function getPatterns(bool $cached = true): array
    {
        return $this->loadPatterns(self::DEFAULT_PATTERNS, $cached);
    }

    public function getAll(bool $cached = true): array
    {
        return [
            'colors' => $this->getColors($cached),
            'defects' => $this->getDefects($cached),
            'stains' => $this->getStains($cached),
            'patterns' => $this->getPatterns($cached),
        ];
    }

    /**
     * Save a rubric dictionary or pattern list and invalidate caches.
     */
    public function saveRubric(string $type, array $items): void
    {
        $cleaned = array_values(array_filter(array_map('trim', $items)));

        if ($type === 'patterns') {
            $this->savePatternsList($cleaned);
            Cache::forget('patterns_list');
            Cache::forget('menu_files_list');
            Cache::forget('paradou.option_image_paths');
            return;
        }

        $map = [
            'colors' => 'Couleur.db',
            'defects' => 'Defauts.db',
            'stains' => 'Taches.db',
        ];
        if (!isset($map[$type])) {
            throw new \InvalidArgumentException("Type de rubrique invalide : {$type}");
        }

        $filename = $map[$type];
        $this->saveDictionary($filename, $cleaned);
        Cache::forget("dict_{$filename}");
        Cache::forget('menu_files_list');
        Cache::forget('paradou.option_image_paths');
    }

    /**
     * Resolve relative public paths for all option cards once and cache them.
     */
    public function getOptionImagePaths(array $rubrics, bool $cached = true): array
    {
        $resolver = function () use ($rubrics) {
            $result = [];
            foreach (['colors', 'patterns', 'defects', 'stains'] as $type) {
                $result[$type] = [];
                foreach (($rubrics[$type] ?? []) as $name) {
                    $result[$type][$name] = $this->resolvePublicOptionPath($type, (string) $name);
                }
            }
            return $result;
        };

        return $cached ? Cache::remember('paradou.option_image_paths', 3600, $resolver) : $resolver();
    }

    private function resolvePublicOptionPath(string $type, string $name): string
    {
        $slug = Str::slug($name);
        $aliases = [
            'patterns' => [
                'a-reure' => 'a-rayures',
                'mouchte' => 'mouchete',
                '3-colors' => '3-colors',
                'peau-de-pech' => 'peau-de-pech',
                'paye-de-galle' => 'a-carreaux',
            ],
            'defects' => [
                'accroc' => 'dechire',
                'usure' => 'delave',
                'fermeture-eclair' => 'trou',
                'fermeture-eclair-cassee' => 'trou',
            ],
            'stains' => [
                'collier-souillee' => 'col-souille',
                'col-souille' => 'col-souille',
                'encre' => 'encregraisse',
                'graisse' => 'encregraisse',
            ],
            'colors' => [
                'blanc-casse' => 'blanc-casse',
                'bleu-ciel' => 'bleu-ciel',
                'bleu-marine' => 'bleu-marine',
                'bleu-turquoise' => 'bleu-turquoise',
                'blond-venitien' => 'blond-venitien',
                'vert-eau' => 'vert-eau',
                'vert-emeraude' => 'vert-emeraude',
                'vert-olive' => 'vert-olive',
                'vert-pistache' => 'vert-pistache',
                'saumon-clair' => 'saumon-clair',
                'saumon-fonce' => 'saumon-fonce',
            ],
        ];

        if (isset($aliases[$type][$slug])) {
            $slug = $aliases[$type][$slug];
        }

        foreach (['jpg', 'jpeg', 'png', 'webp', 'svg'] as $ext) {
            $relPath = "images/options/{$type}/{$slug}.{$ext}";
            if (file_exists(public_path($relPath))) {
                return $relPath;
            }
        }

        $folderMap = [
            'patterns' => 'Motifs',
            'defects' => 'Defauts',
            'stains' => 'Taches',
        ];
        if (isset($folderMap[$type])) {
            $folder = $folderMap[$type];
            $candidates = [
                "images/{$folder}/{$name}.jpg",
                "images/{$folder}/0-{$name}.jpg",
                "images/{$folder}/0- {$name}.jpg",
                "images/{$folder}/" . ucfirst(strtolower($name)) . ".jpg",
            ];
            foreach ($candidates as $cand) {
                if (file_exists(public_path($cand))) {
                    return $cand;
                }
            }
        }

        $fallbacks = [
            'colors' => 'images/options/colors/gris.svg',
            'patterns' => 'images/options/patterns/uni.svg',
            'defects' => 'images/options/defects/dechire.svg',
            'stains' => 'images/options/stains/aliments.svg',
        ];

        return isset($fallbacks[$type]) && file_exists(public_path($fallbacks[$type])) ? $fallbacks[$type] : '';
    }

    /**
     * Resolve option image content and MIME type (file match or generated SVG placeholder).
     */
    public function resolveOptionImage(string $type, string $name): array
    {
        $name = urldecode($name);
        $searchName = strtolower(trim($name));
        $menuPath = $this->getMenuPath();

        if (File::isDirectory($menuPath)) {
            $mappedName = $this->mapOptionFilename($type, $searchName);
            $filesInfo = Cache::remember('menu_files_list', 3600, fn () => $this->scanMenuImages($menuPath));

            if (isset($filesInfo[$mappedName])) {
                $info = $filesInfo[$mappedName];
                if (File::exists($info['path'])) {
                    return [
                        'content' => File::get($info['path']),
                        'mime' => 'image/' . ($info['ext'] === 'png' ? 'png' : 'jpeg'),
                    ];
                }
            }
        }

        $slugs = [
            preg_replace('/[^a-z0-9]/', '_', strtolower($name)),
            Str::slug($name),
        ];
        foreach ($slugs as $sl) {
            foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                $customPath = public_path("images/options/{$type}/{$sl}.{$ext}");
                if (File::exists($customPath)) {
                    $mime = ($ext === 'png') ? 'image/png' : (($ext === 'webp') ? 'image/webp' : 'image/jpeg');
                    return [
                        'content' => File::get($customPath),
                        'mime' => $mime,
                    ];
                }
            }
        }

        $folderMap = [
            'patterns' => 'Motifs',
            'defects' => 'Defauts',
            'stains' => 'Taches',
        ];
        if (isset($folderMap[$type])) {
            $folder = $folderMap[$type];
            $candidates = [
                public_path("images/{$folder}/{$name}.jpg"),
                public_path("images/{$folder}/0-{$name}.jpg"),
                public_path("images/{$folder}/0- {$name}.jpg"),
                public_path("images/{$folder}/" . ucfirst(strtolower($name)) . ".jpg"),
            ];
            foreach ($candidates as $cand) {
                if (File::exists($cand)) {
                    return [
                        'content' => File::get($cand),
                        'mime' => 'image/jpeg',
                    ];
                }
            }
        }

        return [
            'content' => $this->generateSvgPlaceholder($type, $name),
            'mime' => 'image/svg+xml',
        ];
    }

    private function loadDictionary(string $filename, array $fallback, bool $cached = true): array
    {
        $reader = function () use ($filename, $fallback) {
            $candidates = [
                $this->getDbPath() . '/' . $filename,
                storage_path('app/db/' . $filename),
                storage_path('app/Menu/0/2/' . $filename),
            ];

            foreach (array_unique($candidates) as $filePath) {
                if (File::exists($filePath)) {
                    try {
                        $raw = File::get($filePath);
                        $content = mb_check_encoding($raw, 'UTF-8')
                            ? $raw
                            : mb_convert_encoding($raw, 'UTF-8', 'Windows-1252, ISO-8859-1, UTF-8');
                        $lines = explode("\n", str_replace("\r\n", "\n", $content));
                        $items = array_filter(array_map('trim', $lines));
                        if (count($items) > 0) {
                            return array_values($items);
                        }
                    } catch (\Exception $e) {
                        // Ignore malformed file and try next source
                    }
                }
            }

            return $fallback;
        };

        return $cached ? Cache::remember("dict_{$filename}", 3600, $reader) : $reader();
    }

    private function saveDictionary(string $filename, array $items): void
    {
        $dbPath = $this->getDbPath();
        File::ensureDirectoryExists($dbPath);
        $filePath = $dbPath . '/' . $filename;

        $content = mb_convert_encoding(implode("\r\n", $items) . "\r\n", 'Windows-1252', 'UTF-8');
        File::put($filePath, $content);
    }

    private function loadPatterns(array $fallback, bool $cached = true): array
    {
        $reader = function () use ($fallback) {
            $menuPath = $this->getMenuPath();
            if (File::isDirectory($menuPath)) {
                try {
                    $patterns = [];
                    foreach (File::files($menuPath) as $file) {
                        if ($file->getExtension() === 'txt') {
                            $filename = pathinfo($file->getFilename(), PATHINFO_FILENAME);
                            if (str_starts_with($filename, '0-')) {
                                $clean = preg_replace('/^0-\s*/', '', $filename);
                                if (strtolower($clean) === 'a reure') {
                                    $clean = 'A rayures';
                                } elseif (strtolower($clean) === 'mouchte') {
                                    $clean = 'Moucheté';
                                }
                                $patterns[] = $clean;
                            }
                        }
                    }
                    if (count($patterns) > 0) {
                        return array_values(array_unique($patterns));
                    }
                } catch (\Exception $e) {
                    // Ignore and use fallback
                }
            }

            return $fallback;
        };

        return $cached ? Cache::remember('patterns_list', 3600, $reader) : $reader();
    }

    private function savePatternsList(array $newPatterns): void
    {
        $menuPath = $this->getMenuPath();
        File::ensureDirectoryExists($menuPath);

        $standardizedNew = [];
        foreach ($newPatterns as $pat) {
            $fsName = $pat;
            if (strtolower($pat) === 'a rayures') {
                $fsName = 'A reure';
            } elseif (strtolower($pat) === 'moucheté') {
                $fsName = 'Mouchte';
            }
            $standardizedNew[$fsName] = $pat;
        }

        $existingFiles = [];
        foreach (File::files($menuPath) as $file) {
            $filename = pathinfo($file->getFilename(), PATHINFO_FILENAME);
            if (str_starts_with($filename, '0-') && strtolower($file->getExtension()) === 'txt') {
                $clean = preg_replace('/^0-\s*/', '', $filename);
                $existingFiles[$clean] = true;
            }
        }

        foreach ($standardizedNew as $fsName => $origName) {
            $txtPath = $menuPath . '/0-' . $fsName . '.txt';
            if (!File::exists($txtPath)) {
                File::put($txtPath, "0\r\n");
            }
        }

        foreach ($existingFiles as $fsName => $exists) {
            if (!isset($standardizedNew[$fsName])) {
                foreach (['txt', 'jpg'] as $ext) {
                    $path = $menuPath . '/0-' . $fsName . '.' . $ext;
                    if (File::exists($path)) {
                        File::delete($path);
                    }
                }
            }
        }
    }

    private function mapOptionFilename(string $type, string $searchName): string
    {
        if ($type === 'patterns') {
            return match ($searchName) {
                'a rayures' => 'a reure',
                'moucheté' => 'mouchte',
                default => $searchName,
            };
        }

        if ($type === 'colors') {
            return match ($searchName) {
                'bleu ciel' => 'b.cile',
                'bleu marine' => 'bleu nuit',
                'marron' => 'maron',
                'orange' => 'oronge',
                'vert' => 'ver',
                default => $searchName,
            };
        }

        return $searchName;
    }

    private function scanMenuImages(string $menuPath): array
    {
        if (!File::isDirectory($menuPath)) {
            return [];
        }

        try {
            $list = [];
            foreach (File::files($menuPath) as $file) {
                $ext = strtolower($file->getExtension());
                if (in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
                    $filename = pathinfo($file->getFilename(), PATHINFO_FILENAME);
                    $cleanFile = strtolower(trim($filename));
                    $entry = ['path' => $file->getPathname(), 'ext' => $ext];
                    $list[$cleanFile] = $entry;
                    $list[preg_replace('/^0-\s*/', '', $cleanFile)] = $entry;
                }
            }
            return $list;
        } catch (\Exception $e) {
            return [];
        }
    }

    private function generateSvgPlaceholder(string $type, string $name): string
    {
        $bg = '#0f172a';
        $search = strtolower(trim($name));

        if ($type === 'colors') {
            $colorMap = [
                'argent' => '#c0c0c0', 'azur' => '#f0ffff', 'beige' => '#f5f5dc', 'blanc' => '#ffffff',
                'blanc cassé' => '#f5f5f0', 'bleu' => '#1e3a8a', 'bleu ciel' => '#38bdf8', 'bleu marine' => '#1e1b4b',
                'bleu turquoise' => '#06b6d4', 'bordeaux' => '#7f1d1d', 'brun' => '#78350f', 'écru' => '#f5f5e9',
                'fauve' => '#b45309', 'grenat' => '#991b1b', 'gris' => '#6b7280', 'ivoire' => '#fffff0',
                'jaune' => '#eab308', 'kaki' => '#606730', 'marron' => '#451a03', 'mauve' => '#c084fc',
                'or' => '#eab308', 'orange' => '#f97316', 'rose' => '#ec4899', 'rouge' => '#ef4444',
                'saumon' => '#fca5a5', 'sépia' => '#78350f', 'vert' => '#22c55e', 'vert émeraude' => '#10b981',
                'vert eau' => '#a7f3d0', 'vert pistache' => '#bef264', 'vert olive' => '#65a30d',
                'violet' => '#8b5cf6', 'noir' => '#000000', 'fushia' => '#d946ef',
            ];
            $hex = $colorMap[$search] ?? '#475569';
            $svgContent = "<circle cx='50' cy='50' r='32' fill='{$hex}' stroke='#334155' stroke-width='2'/>";
        } elseif ($type === 'patterns') {
            if ($search === 'a carreaux') {
                $svgContent = "<rect width='100' height='100' fill='none'/><path d='M 0,20 L 100,20 M 0,40 L 100,40 M 0,60 L 100,60 M 0,80 L 100,80 M 20,0 L 20,100 M 40,0 L 40,100 M 60,0 L 60,100 M 80,0 L 80,100' stroke='#334155' stroke-width='2'/>";
            } elseif ($search === 'a rayures') {
                $svgContent = "<rect width='100' height='100' fill='none'/><path d='M 0,15 L 100,15 M 0,35 L 100,35 M 0,55 L 100,55 M 0,75 L 100,75 M 0,95 L 100,95' stroke='#334155' stroke-width='4'/>";
            } elseif ($search === 'bi color') {
                $svgContent = "<path d='M 0,0 L 100,100 L 0,100 Z' fill='#1e1b4b'/><path d='M 0,0 L 100,0 L 100,100 Z' fill='#312e81'/>";
            } elseif ($search === 'florale') {
                $svgContent = "<circle cx='50' cy='50' r='10' fill='#eab308'/><circle cx='50' cy='32' r='8' fill='#db2777' opacity='0.7'/><circle cx='50' cy='68' r='8' fill='#db2777' opacity='0.7'/><circle cx='32' cy='50' r='8' fill='#db2777' opacity='0.7'/><circle cx='68' cy='50' r='8' fill='#db2777' opacity='0.7'/>";
            } else {
                $svgContent = "<circle cx='20' cy='20' r='2' fill='#475569'/><circle cx='50' cy='30' r='3' fill='#475569'/><circle cx='80' cy='25' r='2' fill='#475569'/><circle cx='30' cy='60' r='3' fill='#475569'/><circle cx='70' cy='70' r='2' fill='#475569'/><circle cx='45' cy='85' r='4' fill='#475569'/>";
            }
        } elseif ($type === 'defects') {
            if (str_contains($search, 'bouton')) {
                $svgContent = "<circle cx='50' cy='50' r='22' fill='none' stroke='#f59e0b' stroke-width='3'/><circle cx='42' cy='42' r='2.5' fill='#f59e0b'/><circle cx='58' cy='42' r='2.5' fill='#f59e0b'/><circle cx='42' cy='58' r='2.5' fill='#f59e0b'/><circle cx='58' cy='58' r='2.5' fill='#f59e0b'/><path d='M 35,35 L 65,65' stroke='#ef4444' stroke-width='3.5'/>";
            } elseif (str_contains($search, 'déchir') || str_contains($search, 'trou') || str_contains($search, 'col')) {
                $svgContent = "<path d='M 25,50 Q 40,25 50,50 T 75,50' fill='none' stroke='#ef4444' stroke-width='4' stroke-linecap='round'/><circle cx='50' cy='50' r='6' fill='#0f172a' stroke='#ef4444' stroke-width='2.5'/>";
            } else {
                $svgContent = "<path d='M 50,18 L 82,72 L 18,72 Z' fill='none' stroke='#f59e0b' stroke-width='4' stroke-linejoin='round'/><text x='50' y='64' font-family='system-ui, sans-serif' font-size='26' font-weight='bold' fill='#f59e0b' text-anchor='middle'>!</text>";
            }
        } else {
            $stainColor = '#8b5cf6';
            if (str_contains($search, 'café') || str_contains($search, 'aliment') || str_contains($search, 'boue')) {
                $stainColor = '#b45309';
            } elseif (str_contains($search, 'sang') || str_contains($search, 'vin')) {
                $stainColor = '#b91c1c';
            } elseif (str_contains($search, 'encre') || str_contains($search, 'biro') || str_contains($search, 'peint')) {
                $stainColor = '#2563eb';
            } elseif (str_contains($search, 'javel')) {
                $stainColor = '#fef08a';
            } elseif (str_contains($search, 'transpi')) {
                $stainColor = '#cbd5e1';
            }
            $svgContent = "<path d='M50 25 C62 20, 78 32, 70 48 C62 64, 78 78, 52 74 C26 70, 22 80, 18 60 C14 40, 28 26, 50 25 Z' fill='{$stainColor}' opacity='0.8'/>";
        }

        return "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' fill='{$bg}'/>{$svgContent}</svg>";
    }
}
