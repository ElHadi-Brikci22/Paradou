@echo off
chcp 65001 >nul
title Preparation du Package Client Hors-Ligne - PARADOU

set "BASE_DIR=%~dp0"
cd /d "%BASE_DIR%"

echo ========================================================
echo   GENERATION DU DOSSIER CLIENT (PRODUCTION HORS-LIGNE)
echo ========================================================
echo.
echo Ce script va generer une version nettoyee et securisee 
echo de l'application dans un dossier separe, sans vos secrets,
echo sans historique Git, et avec le code protege.
echo.

rem Trouver PHP
set "PHP_BIN=php"
where php >nul 2>&1
if %ERRORLEVEL% neq 0 (
    if exist "C:\laragon\bin\php" (
        for /d %%P in ("C:\laragon\bin\php\php-*") do (
            if exist "%%P\php.exe" set "PHP_BIN=%%P\php.exe"
        )
    )
)

"%PHP_BIN%" scripts\package_client_release.php

echo.
echo ========================================================
echo Appuyez sur une touche pour fermer cette fenetre...
pause >nul
