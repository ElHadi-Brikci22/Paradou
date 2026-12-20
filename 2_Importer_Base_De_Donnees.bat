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
