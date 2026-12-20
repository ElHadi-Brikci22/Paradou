# Rapport d'Audit & Plan de Refactoring — PARADOU POS (MSK DRY PLUS)

> **Statut :** `TOUS LES LOTS A1–A3 & B1–B3 EXÉCUTÉS ET VÉRIFIÉS`  
> **Date de l'audit :** 16 Décembre 2026  
> **Mise à jour exécution :** Lots A1, A2, A3 et B1, B2, B3 exécutés et vérifiés le 16 Décembre 2026 (`RubricsService`, `config/paradou.php`, refactoring `DashboardController` & `OrderController`, `AutoLogoutOnInactivity` configurable, découpage modales Blade en `partials/`, `61 passed / 5 échecs préexistants` sur `php artisan test`, routes principales HTTP 200 OK).

---

## Synthèse Rapide de l'Audit

| Axe | Constat actuel | Gain / Impact attendu |
| :--- | :--- | :--- |
| **1. Nettoyage Racine & `scratch/`** | ~195 fichiers temporaires, doublons `.txt`/`.twt`/`.json`, scripts d'octobre 2026 | Arborescence propre, suppression de **~2,2 Mo** de résidus dev |
| **2. Nettoyage Images (`public/images/`)** | **~1 141 images orphelines** (non référencées en BDD dans `garment_items`) | Libération d'environ **~94 Mo** (`catalogue 1`, `Photos_Articles_Pressing`, `catalogue_dataset`, orphelins `catalog/`) |
| **3. Refactoring Backend (`app/`)** | Logique dupliquée sur 3 contrôleurs, chemins Windows codés en dur (`c:/Users/hadib/...`), contrôleurs de 500–820 lignes | Code DRY maintenable, testable, portable sur n'importe quel PC |
| **4. Modularisation Vues (`resources/views/`)** | `checkout/index.blade.php` (215 Ko), `orders/index.blade.php` (142 Ko), `dashboard.blade.php` (105 Ko) | Extraction de modales en partiels Blade sans changer l'UI |

---

## Partie A — Plan de Nettoyage des Fichiers & Dossiers

### Lot A1 — Suppression Sûre (Fichiers Temporaires, Debug & Doublons déjà en BDD)
Ces fichiers ne sont **référencés par aucune route, vue ou fonctionnalité active** de l'application :

1. **Dossier `scratch/` (185 fichiers — `1,83 Mo`) :**
   - Anciens scripts ponctuels d'octobre 2026 (`assign_*.php`, `check_*.php`, `parse_*.php`, `test_*.php`, `backup_prices_before_import_*.json`, `catalog.zip`, `updates_plan.json`, etc.).
   - **Action proposée :** Suppression complète du dossier `scratch/`.

2. **Doublons & dumps catalogue à la racine (déjà importés dans MySQL `msk_dry_plus`) :**
   - `items.json` (`18,1 Ko`) & `items.txt` (`18,1 Ko`) — doublons exacts de vieux exports JSON.
   - `liste_articles_catalogue_complet.txt` (`55,0 Ko`), `liste_articles_homme_femme_blanchisserie.txt` (`55,0 Ko`), `liste_articles_homme_femme_blanchisserie.twt` (`55,0 Ko`, faute de frappe `.twt`) — 3 copies identiques de 54 965 octets.
   - `dump.php` (`301 o`) — script de debug.
   - `devis_paradou.html` (`12,4 Ko`) — ancien devis commercial statique.
   - `~$Catalogue_Le_Paradou_Pressing_Blanchisserie_Lavage_au_kilo.xlsx` (`165 o`) — fichier verrou temporaire Microsoft Excel.
   - `resources/views/welcome.blade.php` (`72,3 Ko`) — vue par défaut de Laravel inutilisée (`/` pointe vers `CheckoutController@index`).

3. **Anciens fichiers JSON/backups d'import catalogue dans `storage/app/` :**
   - `storage/app/catalog_extracted.json` (`128 Ko`), `storage/app/catalog_full_perfect.json` (`67 Ko`), `storage/app/catalog_verified.json` (`110 Ko`).
   - `storage/app/backups/catalog_backup_2026-*.json` (4 fichiers, `~908 Ko`).
   - *(On conserve impérativement `storage/app/ticket_settings.json`, `storage/app/backup_settings.json`, `storage/app/db/*.db` et `storage/app/Menu/`.)*

---

### Lot A2 — Nettoyage des Images Orphelines dans `public/images/` (~94 Mo)
Vérification effectuée directement sur la table `garment_items` (`368` articles en base) :

| Dossier | Fichiers sur disque | Taille | Références actives en BDD | Action proposée |
| :--- | :---: | :---: | :---: | :--- |
| `public/images/catalogue 1/` | 468 | **36,34 Mo** | **0** | Supprimer le dossier |
| `public/images/Photos_Articles_Pressing/` | 142 | **35,24 Mo** | **0** | Supprimer le dossier |
| `public/images/catalogue_dataset/` | 350 | **1,64 Mo** | **1 seul article** | Déplacer l'unique image utilisée dans `images/catalog/`, mettre à jour l'article en BDD, puis supprimer `catalogue_dataset/` |
| `public/images/catalog/` | 189 | **22,49 Mo** | **7 articles** | Conserver les 7 fichiers utilisés (et le dossier pour les futurs uploads), supprimer les ~182 fichiers orphelins |
| `articles homme/`, `article Femme/`, `articles enfants/`, `articles bébé/`, `article cuir & daim/`, `articles blanchisserie/`, `Defauts/`, `Motifs/`, `Taches/`, `options/` | ~430 | ~17 Mo | **358+ articles + options** | **CONSERVER INTACTS** |

> [!NOTE]
> `database.sql`, `2_Importer_Base_De_Donnees.bat`, `Sauvegarder_Base_De_Donnees.bat`, `Creer_Raccourci_Bureau.*`, `Lancer_MSK_Caisse.*`, `demarrer_caisse_desktop.bat`, `scripts/package_client_release.php` sont **conservés** car utilisés par l'installation et la génération du package client.

---

### Lot A3 — Rangement / Archivage (à valider selon votre préférence)
Ces éléments sont aujourd'hui éparpillés à la racine :
- **Fichiers Excel & scripts d'import initial :**
  - `Catalogue_Le_Paradou_avec_prix_dca1ca7a-ae3c-4b72-831f-86ac8cd0d0cb.xlsx` (`58,7 Ko`)
  - `Catalogue_Le_Paradou_Pressing_Blanchisserie_Lavage_au_kilo.xlsx` (`34,3 Ko`)
  - `scripts/extract_catalog.py`, `app/Console/Commands/ImportExcelCatalog.php`, `app/Console/Commands/ImportMskData.php`
  - *Proposition :* Soit supprimer les `.xlsx` (puisque le catalogue est en BDD et gérable via `/admin/catalog` & `/admin/prices`), soit les déplacer dans un sous-dossier `scripts/imports/` si vous souhaitez les garder comme archive.
- **Anciens prompts / notes / guides :**
  - `PLAN_ACTION_ELECTRON_OFFLINE.txt`, `PROMPT_CORRECTION_CAISSE.txt`, `PROMPT_AMELIORATIONS_CLIENT.txt`, `prompt derniere version.txt`, `GUIDE_HEBERGEMENT_OCTENIUM.txt`, `INSTALLATION_NOUVELLE_MACHINE.md`, `CHANGELOG.md`.
  - *Proposition :* Les déplacer dans `documentation/archives/` (ou supprimer les anciens prompts déjà appliqués si vous n'en avez plus besoin).

---

## Partie B — Plan de Refactoring du Code (Qualité & Architecture)

### Lot B1 — Élimination de la Duplication & Des Chemins Personnels Codés en Dur
1. **Créer `App\Services\RubricsService` :**
   - Aujourd'hui, le chargement des dictionnaires (`Couleur.db`, `Defauts.db`, `Taches.db`), les listes de fallback de 20+ lignes, le nettoyage des noms de motifs (`a reure` → `A rayures`, `mouchte` → `Moucheté`) et le chemin personnel `c:/Users/hadib/OneDrive/Bureau/MSK-DRY-PLUS-2022/...` sont **dupliqués** dans :
     - `CheckoutController` (`getDictionary`, `getPatterns`, `getOptionImage`)
     - `Admin\RubricsController` (`getDbPath`, `getMenuPath`, `loadDictionary`, `loadPatterns`)
     - `Api\PosApiController` (`loadDictionary`, `bootstrap`)
   - **Refactoring :** Centraliser toute cette logique dans `RubricsService` (avec chemin configurable via `config/paradou.php` / `.env` au lieu d'un chemin `c:/Users/hadib/...` en dur, et fallback propre sur `storage/app/db` et `storage/app/Menu/0/2`).

### Lot B2 — Découpage des Contrôleurs Volumineux
2. **Refactorer `Admin\DashboardController` (`823` lignes → méthodes claires & testables) :**
   - Supprimer les 4 répétitions du filtre de segment (`blanchisserie`, `teinture`, `others`) via un helper unique `matchesServiceSegment(string $serviceCode, string $segment): bool` et `applySegmentFilter($query, string $segment)`.
   - Extraire `resolveDateRange(Request $request): array`, `computeGlobalMetrics(...)`, `computeSegmentedMetrics(...)`, `buildCreditStats(...)` et `buildActorDossier(...)`.
3. **Refactorer `OrderController` (`store` & `update` — `507` lignes) :**
   - Extraire la validation commune et le calcul des lignes (`items`, `is_express`, tapis `is_carpet`/`is_measured`, remises `%` / `DA`) dans un service `App\Services\OrderCalculationService` (ou méthodes privées partagées) afin d'éviter toute divergence entre création et modification de commande.
4. **Nettoyer le code mort :**
   - `app/Http/Middleware/AutoLogoutOnInactivity.php` : entièrement commenté dans `handle()` et dans `bootstrap/app.php`. À transformer proprement en option pilotée par `.env` (`AUTO_LOGOUT_ENABLED=false`) ou à supprimer si définitivement abandonné.

### Lot B3 — Modularisation des Vues Blade Géantes *(Zéro changement visuel)*
5. **Découper les vues monolithiques en partiels Blade lisibles :**
   - `resources/views/checkout/index.blade.php` (`215 Ko` / `4 021` lignes) → extraire les modales (`client-modal`, `options-modal`, `validation-modal`, `tag-count-modal`, `printer-modal`) dans `resources/views/checkout/partials/`.
   - `resources/views/orders/index.blade.php` (`142 Ko` / `2 475` lignes) → extraire les modales de détail, livraison et règlement crédit dans `resources/views/orders/partials/`.
   - `resources/views/admin/dashboard.blade.php` (`105 Ko`) → extraire le dossier acteur et les modales (`expense-modal`, `leave-modal`) dans `resources/views/admin/dashboard/partials/`.

---

## Partie C — Protocole d'Exécution & Vérification

Si vous approuvez ce plan (en tout ou en partie) :
1. **Sauvegarde de sécurité avant nettoyage :** vérification Git (`git status`) + export/copie de sûreté si nécessaire.
2. **Exécution par lots** (Nettoyage fichiers/images → Refactoring Services/Contrôleurs → Découpage Blade).
3. **Validation systématique :**
   - Exécution complète de la suite PHPUnit (`php artisan test`).
   - Vérification de l'affichage de toutes les images actives du catalogue (`garment_items.image_path` → `file_exists(public_path($path))`).
   - Mise à jour de `documentation/CAHIER_DES_CHARGES_ET_ARCHITECTURE.md` et `documentation/MANUEL_UTILISATION.md` conformément à `AGENTS.md`.
