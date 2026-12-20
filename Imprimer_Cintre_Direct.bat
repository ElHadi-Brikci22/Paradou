@echo off
title Impression Autonome - Cintre Direct (Mode Silencieux)
echo Lancement de l'impression directe des étiquettes cintres...
start chrome.exe --kiosk-printing --app=http://localhost:8000/cintre
exit
