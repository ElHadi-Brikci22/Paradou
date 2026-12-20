@echo off
title PARADOU POS - Generateur Prive de Cle de Licence Hors-Ligne
chcp 65001 >nul
set "BASE_DIR=%~dp0"
cd /d "%BASE_DIR%"

set "PHP_EXE=php.exe"
if exist "C:\laragon\bin\php" (
    for /d %%D in ("C:\laragon\bin\php\php-8*") do (
        if exist "%%D\php.exe" set "PHP_EXE=%%D\php.exe"
    )
)

echo ===================================================================
echo   PARADOU POS - GENERATEUR PRIVE DE LICENCE CLIENT (ED25519)
echo   (Ne jamais copier ce script ni storage/app/private chez le client)
echo ===================================================================
echo.
"%PHP_EXE%" artisan license:issue
echo.
pause
