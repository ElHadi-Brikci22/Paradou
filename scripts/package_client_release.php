<?php
/**
 * Script de préparation du package client hors-ligne (Production Release).
 * 
 * Ce script :
 * 1. Crée une copie propre dans un dossier de destination sans aucun historique Git ni fichiers de dev.
 * 2. Supprime tests, scripts python/scraping, notes internes, node_modules.
 * 3. Protège le code source PHP en retirant tous les commentaires et annotations.
 * 4. Génère un .env de production sécurisé (APP_DEBUG=false).
 * 5. Ajoute les lanceurs silencieux Windows pour le client.
 */

$sourceDir = realpath(__DIR__ . '/..');
$targetDir = 'C:\\laragon\\www\\Paradou_Client_Production';

// Possibilité de passer le dossier de destination en argument
if (isset($argv[1]) && !empty($argv[1])) {
    $targetDir = rtrim($argv[1], "\\/");
}

echo "========================================================\n";
echo "   PREPARATION DU PACKAGE CLIENT HORS-LIGNE (PROD)\n";
echo "========================================================\n";
echo "Source      : {$sourceDir}\n";
echo "Destination : {$targetDir}\n";
echo "========================================================\n\n";

// 1. Préparation du dossier cible
if (is_dir($targetDir)) {
    echo "[*] Nettoyage du dossier de destination existant...\n";
    // Supprimer récursivement sauf si vide
    deleteDirectory($targetDir);
}
mkdir($targetDir, 0755, true);

// 2. Liste blanche des dossiers et fichiers à copier
$dirsToCopy = [
    'app',
    'bootstrap',
    'config',
    'database/migrations',
    'database/seeders',
    'public',
    'resources/views',
    'routes',
    'vendor',
];

$filesToCopy = [
    'artisan',
    'composer.json',
    'database.sql',
    'Sauvegarder_Base_De_Donnees.bat',
    'Creer_Raccourci_Bureau.bat',
    'Creer_Raccourci_Bureau.vbs',
];

// 3. Copie des fichiers
foreach ($dirsToCopy as $d) {
    $src = $sourceDir . DIRECTORY_SEPARATOR . $d;
    $dst = $targetDir . DIRECTORY_SEPARATOR . $d;
    if (is_dir($src)) {
        echo "[+] Copie du dossier : {$d}...\n";
        copyDirectory($src, $dst);
    }
}

foreach ($filesToCopy as $f) {
    $src = $sourceDir . DIRECTORY_SEPARATOR . $f;
    $dst = $targetDir . DIRECTORY_SEPARATOR . $f;
    if (file_exists($src)) {
        echo "[+] Copie du fichier : {$f}...\n";
        copy($src, $dst);
    }
}

// 3.b Copie de l'installateur Desktop Electron
$installerName = 'Paradou POS Caisse Setup 1.0.0.exe';
$desktopInstallerSrc = $sourceDir . DIRECTORY_SEPARATOR . 'paradou-pos-desktop' . DIRECTORY_SEPARATOR . 'dist' . DIRECTORY_SEPARATOR . $installerName;
if (file_exists($desktopInstallerSrc)) {
    echo "[+] Copie de l'installateur Electron Desktop ({$installerName})...\n";
    $installerTargetDir = $targetDir . DIRECTORY_SEPARATOR . 'Installateur_Desktop';
    if (!is_dir($installerTargetDir)) {
        mkdir($installerTargetDir, 0755, true);
    }
    copy($desktopInstallerSrc, $installerTargetDir . DIRECTORY_SEPARATOR . $installerName);
}

// 4. Nettoyage de sécurité dans 'public/'
$hotFile = $targetDir . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'hot';
if (file_exists($hotFile)) {
    @unlink($hotFile);
}

// 5. Création de l'arborescence storage (et copie propre des dictionnaires rubriques + paramètres ticket)
echo "[*] Initialisation de l'arborescence storage...\n";
$storageDirs = [
    'storage/app/public',
    'storage/app/db',
    'storage/app/Menu',
    'storage/framework/cache/data',
    'storage/framework/sessions',
    'storage/framework/views',
    'storage/logs',
    'sauvegardes',
];

foreach ($storageDirs as $sd) {
    $p = $targetDir . DIRECTORY_SEPARATOR . $sd;
    if (!is_dir($p)) {
        mkdir($p, 0777, true);
    }
}

foreach (['storage/app/db', 'storage/app/Menu'] as $rubricDir) {
    $srcRubric = $sourceDir . DIRECTORY_SEPARATOR . $rubricDir;
    $dstRubric = $targetDir . DIRECTORY_SEPARATOR . $rubricDir;
    if (is_dir($srcRubric)) {
        copyDirectory($srcRubric, $dstRubric);
    }
}
$ticketSettingsSrc = $sourceDir . DIRECTORY_SEPARATOR . 'storage/app/ticket_settings.json';
if (file_exists($ticketSettingsSrc)) {
    copy($ticketSettingsSrc, $targetDir . DIRECTORY_SEPARATOR . 'storage/app/ticket_settings.json');
}

// Sécurité : retirer l'outil d'émission de licences et toute clé privée du package client
$filesToExcludeFromClient = [
    $targetDir . DIRECTORY_SEPARATOR . 'app/Console/Commands/IssueLicenseCommand.php',
    $targetDir . DIRECTORY_SEPARATOR . 'storage/app/license.key',
];
foreach ($filesToExcludeFromClient as $excludePath) {
    if (file_exists($excludePath)) {
        @unlink($excludePath);
    }
}
$privateDirInTarget = $targetDir . DIRECTORY_SEPARATOR . 'storage/app/private';
if (is_dir($privateDirInTarget)) {
    deleteDirectory($privateDirInTarget);
}

// 6. Protection du code PHP dans 'app/' (Suppression commentaires + encodage obfusqué des couches critiques)
echo "[*] Protection et obfuscation du code source PHP...\n";
$phpFiles = getPhpFiles($targetDir . DIRECTORY_SEPARATOR . 'app');
$protectedCount = 0;
$encodedCount = 0;

foreach ($phpFiles as $file) {
    $normalizedPath = str_replace('\\', '/', $file);
    $isCriticalLayer = str_contains($normalizedPath, '/app/Services/')
        || str_contains($normalizedPath, '/app/Http/Middleware/')
        || str_contains($normalizedPath, '/app/Http/Controllers/');

    if ($isCriticalLayer && encodePhpFile($file)) {
        $encodedCount++;
        $protectedCount++;
    } elseif (protectPhpFile($file)) {
        $protectedCount++;
    }
}
echo "    -> {$protectedCount} fichiers PHP nettoyés ({$encodedCount} encodés/obfusqués pour Services, Middlewares & Contrôleurs).\n";

// 7. Génération du fichier .env de production sécurisé
echo "[*] Génération de la configuration .env de production...\n";
$sourceEnv = $sourceDir . DIRECTORY_SEPARATOR . '.env';
$appKey = 'base64:3mF4j7u6h8l9k0...';
if (file_exists($sourceEnv)) {
    $envContent = file_get_contents($sourceEnv);
    if (preg_match('/APP_KEY=([^\r\n]+)/', $envContent, $m)) {
        $appKey = trim($m[1]);
    }
}

$prodEnv = <<<ENV
APP_NAME=Paradou
APP_VERSION=v1.0
APP_ENV=production
APP_KEY={$appKey}
APP_DEBUG=false
APP_URL=http://127.0.0.1:8000
AUTO_LOGOUT_ENABLED=false
PARADOU_LICENSE_ENFORCED=true

APP_LOCALE=fr
APP_FALLBACK_LOCALE=fr
APP_FAKER_LOCALE=fr_FR

APP_MAINTENANCE_DRIVER=file

BCRYPT_ROUNDS=12

LOG_CHANNEL=daily
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=msk_dry_plus
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_EXPIRE_ON_CLOSE=true
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync

CACHE_STORE=file
CACHE_PREFIX=paradou_pos_cache

MEMCACHED_HOST=127.0.0.1

MAIL_MAILER=log

VITE_APP_NAME="Paradou POS"
ENV;

file_put_contents($targetDir . DIRECTORY_SEPARATOR . '.env', $prodEnv);

// 8. Création des lanceurs Windows professionnels pour le client
echo "[*] Création des lanceurs exécutables client...\n";

// A. Lanceur Batch classique (avec messages)
$launcherBat = <<<BAT
@echo off
title PARADOU - Caisse Tactile POS
set "BASE_DIR=%~dp0"
cd /d "%BASE_DIR%"

echo ===================================================================
echo     LANCEMENT DE LA CAISSE TACTILE - PARADOU
echo ===================================================================

rem 1. Trouver PHP
set "PHP_EXE=php.exe"
if exist "C:\laragon\bin\php" (
    for /d %%D in ("C:\laragon\bin\php\php-8*") do (
        if exist "%%D\php.exe" set "PHP_EXE=%%D\php.exe"
    )
)

rem 2. Trouver MySQL
set "MYSQLD_EXE="
if exist "C:\laragon\bin\mysql" (
    for /d %%D in ("C:\laragon\bin\mysql\mysql-*") do (
        if exist "%%D\bin\mysqld.exe" set "MYSQLD_EXE=%%D\bin\mysqld.exe"
    )
)

rem 3. Demarrer MySQL en tache de fond s'il ne tourne pas deja
tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I /N "mysqld.exe">NUL
if "%ERRORLEVEL%"=="1" (
    if defined MYSQLD_EXE (
        echo [*] Demarrage de la base de donnees...
        start "" /b "%MYSQLD_EXE%" --standalone
        timeout /t 2 /nobreak >nul
    )
)

rem 4. Appliquer automatiquement les migrations SQL si necessaire puis demarrer le serveur
"%PHP_EXE%" artisan migrate --force >nul 2>&1

netstat -ano | findstr :8000 | findstr LISTENING >nul
if "%ERRORLEVEL%"=="1" (
    echo [*] Demarrage du moteur de caisse...
    start "" /b "%PHP_EXE%" artisan serve --host=127.0.0.1 --port=8000
    timeout /t 2 /nobreak >nul
)

rem 5. Lancement de l'application native Electron
set "ELECTRON_LAUNCHED=0"

if exist "%LOCALAPPDATA%\Programs\Paradou POS Caisse\Paradou POS Caisse.exe" (
    start "" "%LOCALAPPDATA%\Programs\Paradou POS Caisse\Paradou POS Caisse.exe"
    set "ELECTRON_LAUNCHED=1"
) else if exist "C:\Program Files\Paradou POS Caisse\Paradou POS Caisse.exe" (
    start "" "C:\Program Files\Paradou POS Caisse\Paradou POS Caisse.exe"
    set "ELECTRON_LAUNCHED=1"
) else if exist "C:\Program Files (x86)\Paradou POS Caisse\Paradou POS Caisse.exe" (
    start "" "C:\Program Files (x86)\Paradou POS Caisse\Paradou POS Caisse.exe"
    set "ELECTRON_LAUNCHED=1"
) else if exist "%BASE_DIR%Installateur_Desktop\Paradou POS Caisse Setup 1.0.0.exe" (
    echo [*] L'application Electron n'est pas encore installee.
    echo [*] Lancement de l'installateur officiel...
    start "" "%BASE_DIR%Installateur_Desktop\Paradou POS Caisse Setup 1.0.0.exe"
    set "ELECTRON_LAUNCHED=1"
)

if "%ELECTRON_LAUNCHED%"=="0" (
    echo [*] Ouverture de l'interface tactile dans le navigateur...
    start http://127.0.0.1:8000
)

echo [OK] Caisse operationnelle.
BAT;
file_put_contents($targetDir . DIRECTORY_SEPARATOR . 'Demarrer_Caisse.bat', $launcherBat);

// B. Lanceur VBScript 100% silencieux (sans aucune fenetre noire)
$launcherVbs = <<<VBS
Set WshShell = CreateObject("WScript.Shell")
' Lance le script de demarrage en mode completement invisible (0)
WshShell.Run "cmd /c """ & CreateObject("Scripting.FileSystemObject").GetParentFolderName(WScript.ScriptFullName) & "\Demarrer_Caisse.bat""", 0, False
VBS;
file_put_contents($targetDir . DIRECTORY_SEPARATOR . 'Lancer_Caisse_Silencieux.vbs', $launcherVbs);

// C. Script d'installation express de l'application Desktop
$installAppBat = <<<BAT
@echo off
title Installation de l'Application Caisse Desktop - PARADOU
set "BASE_DIR=%~dp0"
cd /d "%BASE_DIR%"
if exist "Installateur_Desktop\Paradou POS Caisse Setup 1.0.0.exe" (
    echo ===================================================================
    echo    INSTALLATION DE L'APPLICATION CAISSE TACTILE ELECTRON
    echo ===================================================================
    echo.
    echo [*] Lancement de l'installateur officiel Paradou POS Caisse...
    start "" "Installateur_Desktop\Paradou POS Caisse Setup 1.0.0.exe"
) else (
    echo [ERREUR] Le fichier d'installation est introuvable dans le dossier Installateur_Desktop.
    pause
)
BAT;
file_put_contents($targetDir . DIRECTORY_SEPARATOR . '1_Installer_Application_Desktop.bat', $installAppBat);

// D. Script d'importation 1-clic de la base de données
$importDbBat = <<<BAT
@echo off
title PARADOU - Importation Base de Donnees
chcp 65001 >nul
set "BASE_DIR=%~dp0"
cd /d "%BASE_DIR%"

echo ===================================================================
echo     IMPORTATION DE LA BASE DE DONNEES - PARADOU
echo ===================================================================
echo.

rem Trouver mysql.exe (Laragon ou PATH)
set "MYSQL_EXE=mysql.exe"
where mysql >nul 2>&1
if %ERRORLEVEL% neq 0 (
    if exist "C:\laragon\bin\mysql" (
        for /d %%D in ("C:\laragon\bin\mysql\mysql-*") do (
            if exist "%%D\bin\mysql.exe" set "MYSQL_EXE=%%D\bin\mysql.exe"
        )
    )
)

if not exist "%BASE_DIR%database.sql" (
    echo [ERREUR] Le fichier database.sql est introuvable dans ce dossier.
    pause
    exit /b 1
)

echo [*] Importation des tables et du catalogue en cours...
echo [*] Veuillez patienter quelques secondes...
"%MYSQL_EXE%" -u root < "%BASE_DIR%database.sql"

if %ERRORLEVEL% equ 0 (
    echo [*] Mise a jour automatique de la structure de base de donnees ^(migrations^)...
    set "PHP_EXE=php.exe"
    if exist "C:\laragon\bin\php" (
        for /d %%D in ("C:\laragon\bin\php\php-8*") do (
            if exist "%%D\php.exe" set "PHP_EXE=%%D\php.exe"
        )
    )
    "%PHP_EXE%" artisan migrate --force
    "%PHP_EXE%" artisan cache:clear
    "%PHP_EXE%" artisan view:cache
    echo.
    echo ===================================================================
    echo  [OK] Base de donnees importee et mise a jour avec succes !
    echo ===================================================================
) else (
    echo.
    echo [ERREUR] Impossible de joindre MySQL.
    echo Assurez-vous que Laragon est ouvert et que MySQL est actif ("Tout Demarrer").
)
echo.
pause
BAT;
file_put_contents($targetDir . DIRECTORY_SEPARATOR . '2_Importer_Base_De_Donnees.bat', $importDbBat);

// E. Script numéroté pour créer le raccourci Bureau
$shortcutBat = <<<BAT
@echo off
cd /d "%~dp0"
start "" wscript.exe "%~dp0Creer_Raccourci_Bureau.vbs"
BAT;
file_put_contents($targetDir . DIRECTORY_SEPARATOR . '3_Creer_Raccourci_Bureau.bat', $shortcutBat);

// F. Script d'arret propre de la caisse
$stopBat = <<<BAT
@echo off
title PARADOU - Arret de la Caisse
echo [*] Arret du serveur de caisse Paradou...
for /f "tokens=5" %%a in ('netstat -aon ^| find ":8000" ^| find "LISTENING"') do taskkill /f /pid %%a >nul 2>&1
echo [OK] Serveur arrete.
timeout /t 2 >nul
BAT;
file_put_contents($targetDir . DIRECTORY_SEPARATOR . 'Arreter_Caisse.bat', $stopBat);

echo "\n========================================================\n";
echo "  PACKAGE CLIENT PRET DANS :\n";
echo "  {$targetDir}\n";
echo "========================================================\n";
echo " Secrets proteges : aucun .git, aucun test, aucun script interne.\n";
echo " Fichiers PHP     : commentaires et documentations retires.\n";
echo " Mode             : Production hors-ligne (Debug desactive).\n";
echo "========================================================\n";


// ==============================================================
// Fonctions utilitaires
// ==============================================================

function copyDirectory(string $src, string $dst): void
{
    $dir = opendir($src);
    @mkdir($dst, 0755, true);
    while (false !== ($file = readdir($dir))) {
        if ($file != '.' && $file != '..') {
            if (is_dir($src . '/' . $file)) {
                // Exclusions
                if (in_array($file, ['.git', 'tests', 'node_modules', 'scratch'])) {
                    continue;
                }
                copyDirectory($src . '/' . $file, $dst . '/' . $file);
            } else {
                // Exclure certains fichiers inutiles
                if (in_array($file, ['.DS_Store', 'Thumbs.db', '.gitignore', '.gitattributes'])) {
                    continue;
                }
                copy($src . '/' . $file, $dst . '/' . $file);
            }
        }
    }
    closedir($dir);
}

function deleteDirectory(string $dir): bool
{
    if (!file_exists($dir)) return true;
    if (!is_dir($dir)) return unlink($dir);
    foreach (scandir($dir) as $item) {
        if ($item == '.' || $item == '..') continue;
        if (!deleteDirectory($dir . DIRECTORY_SEPARATOR . $item)) return false;
    }
    return rmdir($dir);
}

function getPhpFiles(string $dir): array
{
    $files = [];
    if (!is_dir($dir)) return $files;
    
    $it = new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS);
    $all = new RecursiveIteratorIterator($it, RecursiveIteratorIterator::LEAVES_ONLY);

    foreach ($all as $file) {
        if ($file->getExtension() === 'php') {
            $files[] = $file->getRealPath();
        }
    }
    return $files;
}

function stripPhpComments(string $code): string
{
    $tokens = token_get_all($code);
    $output = '';

    foreach ($tokens as $token) {
        if (is_array($token)) {
            $id = $token[0];
            $text = $token[1];

            if ($id === T_COMMENT || $id === T_DOC_COMMENT) {
                continue;
            }
            $output .= $text;
        } else {
            $output .= $token;
        }
    }

    return preg_replace("/(\r?\n){3,}/", "\n\n", $output);
}

function protectPhpFile(string $filePath): bool
{
    $code = file_get_contents($filePath);
    if (empty($code)) return false;

    return (bool) file_put_contents($filePath, stripPhpComments($code));
}

function encodePhpFile(string $filePath): bool
{
    $code = file_get_contents($filePath);
    if (empty($code) || !function_exists('gzdeflate')) {
        return protectPhpFile($filePath);
    }

    $stripped = stripPhpComments($code);
    // Retirer la balise d'ouverture <?php (et eventuelle balise fermante) pour execution propre via eval()
    $body = preg_replace('/^\s*<\?php\s*/i', '', $stripped);
    $body = preg_replace('/\?>\s*$/', '', $body);

    $key = random_bytes(16);
    $compressed = gzdeflate($body, 9);
    if ($compressed === false) {
        return protectPhpFile($filePath);
    }

    $len = strlen($compressed);
    $keyLen = strlen($key);
    $xored = '';
    for ($i = 0; $i < $len; $i++) {
        $xored .= $compressed[$i] ^ $key[$i % $keyLen];
    }

    $b64Data = base64_encode($xored);
    $b64Key = base64_encode($key);

    $loader = <<<PHP
<?php
eval((static function (): string {
    \$k = base64_decode('{$b64Key}');
    \$d = base64_decode('{$b64Data}');
    \$l = strlen(\$d);
    \$kl = strlen(\$k);
    \$o = '';
    for (\$i = 0; \$i < \$l; \$i++) {
        \$o .= \$d[\$i] ^ \$k[\$i % \$kl];
    }
    return (string) gzinflate(\$o);
})());

PHP;

    return (bool) file_put_contents($filePath, $loader);
}
