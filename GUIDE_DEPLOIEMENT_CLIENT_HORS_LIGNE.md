# Guide de Déploiement Client Hors-Ligne & Protection du Code

Ce guide récapitule la méthode professionnelle mise en place pour déployer l'application sur le PC d'un client en mode **100% hors-ligne**, tout en **protégeant l'intégralité de vos secrets, de votre code source et de votre propriété intellectuelle**.

---

## 1. Séparation Stricte : Développement vs Client

| Dossier | Rôle | Contenu & Sécurité |
| :--- | :--- | :--- |
| **`C:\laragon\www\Paradou`** (Ce dossier) | **Votre atelier de développement privé** | Contient tout : Git, tests, scripts d'extraction, historique, code source complet avec documentation. **Ce dossier reste chez vous.** |
| **`C:\laragon\www\Paradou_Client_Production`** (Dossier généré) | **Le pack client prêt à livrer** | Version nettoyée, sécurisée, sans aucun secret ni historique. Code PHP protégé et sans commentaires. |

---

## 2. Comment générer le pack client à tout moment ?

Un script automatisé en un clic a été créé à la racine :
👉 **Double-cliquez sur :** `Creer_Package_Client.bat`  
*(ou exécutez `php scripts/package_client_release.php`)*

### Ce que fait ce script automatiquement :
1. **Élimination totale des secrets et fichiers de développement** :
   * ❌ Aucun dossier `.git/` (votre historique GitHub et vos commits restent invisibles pour le client).
   * ❌ Aucun dossier `tests/` (vos 58 tests restent confidentiels).
   * ❌ Aucun dossier `scripts/` (vos scripts Python, extracteurs Excel, etc. ne sont pas copiés).
   * ❌ Aucun dossier `node_modules/` (seuls les fichiers CSS/JS déjà minifiés et compilés dans `public/build/` sont livrés).
3. **Protection du code source PHP & Licence Hors-Ligne** :
   * Tous les fichiers PHP de `app/` sont nettoyés (suppression des commentaires), et les couches critiques (`Services/`, `Http/Middleware/`, `Http/Controllers/`) sont **encodées/obfusquées** dans le package client.
   * La commande génératrice de licences (`IssueLicenseCommand.php`) et la clé privée maître (`storage/app/private/`) sont automatiquement exclues.
   * `.env` généré active **`PARADOU_LICENSE_ENFORCED=true`** et `APP_DEBUG=false`.
4. **Configuration de production sécurisée** :
   * Génération automatique d'un `.env` de production avec `APP_DEBUG=false` (aucune erreur Laravel avec arborescence ou variables d'environnement ne pourra s'afficher à l'écran).
3. **Installateur Desktop Electron intégré** :
   * L'installateur officiel `Paradou POS Caisse Setup 1.0.0.exe` est automatiquement copié dans le sous-dossier `Installateur_Desktop/`.
   * Un script `1_Installer_Application_Desktop.bat` permet de lancer l'installation en un clic sur le poste client.
4. **Lanceurs professionnels Windows** :
   * `Lancer_Caisse_Silencieux.vbs` : Démarre MySQL, PHP et lance automatiquement l'application **Electron native**, de façon **100% invisible en arrière-plan** sans fenêtre noire.
   * `Demarrer_Caisse.bat` : Lanceur avec messages d'information et détection dynamique d'Electron.
   * `Creer_Raccourci_Bureau.bat` : Crée le raccourci officiel **Paradou POS - Caisse** sur le Bureau client.
   * `Arreter_Caisse.bat` : Arrête proprement le serveur de caisse.
   * `Sauvegarder_Base_De_Donnees.bat` : Permet les sauvegardes SQL hors-ligne dans le dossier configuré par le client.

---

## 3. Installation sur l'ordinateur du client (Clé en main)

Sur l'ordinateur du client, il suffit de :
1. Installer Laragon (avec MySQL et PHP).
2. Copier le dossier **`Paradou_Client_Production`** dans son dossier Laragon (ex: `C:\laragon\www\Paradou`).
3. Lancer **`1_Installer_Application_Desktop.bat`** pour installer l'application tactile Electron native.
4. Lancer **`Creer_Raccourci_Bureau.bat`** pour créer l'icône de caisse sur le Bureau.
5. Importer la base avec `2_Importer_Base_De_Donnees.bat` (crée la base propre à jour avec le catalogue complet et un seul compte initial **`Admin`**, mot de passe **`123456`**).
6. **Activer la licence hors-ligne :** au 1er lancement sur le poste client, copier le **Code Machine** (`PRDO-XXXX-XXXX-XXXX`) affiché à l'écran, puis générer la clé depuis votre PC maître via **`Generer_Cle_Licence_Client.bat`** (ou `php artisan license:issue`) et la coller sur l'écran d'activation du client.

---

## 4. Recompiler l'application Electron (si modification du frontend Desktop)

Si vous modifiez l'interface ou les paramètres Electron dans `paradou-pos-desktop/` :
```cmd
cd paradou-pos-desktop
npm run build:win
```
Le fichier sera régénéré dans `paradou-pos-desktop\dist\Paradou POS Caisse Setup 1.0.0.exe` et sera automatiquement réembarqué lors du prochain `Creer_Package_Client.bat`.
