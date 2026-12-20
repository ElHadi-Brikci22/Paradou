# Cahier des Charges Fonctionnel & Technique — PARADOU POS (MSK DRY PLUS)

> **Document de référence (Architecture & Spécifications — Format Mémoire de Projet)**  
> **Projet :** PARADOU POS / MSK DRY PLUS — Système de Caisse Tactile, Gestion de Pressing, Blanchisserie & Teinturerie  
> **Auteur / Concepteur :** Hadi Brikci (`0659219309` / `0775794463` • `hadibrikci@yahoo.com`)  
> **Dernière mise à jour :** 16 Décembre 2026  

---

> [!IMPORTANT]
> **Règle de maintenance documentaire :** Chaque nouvelle fonctionnalité, modification de règle métier, ajout de table/colonne ou changement d'interface doit obligatoirement être documenté dans ce fichier (`documentation/CAHIER_DES_CHARGES_ET_ARCHITECTURE.md`) ainsi que dans le manuel utilisateur (`documentation/MANUEL_UTILISATION.md`), avec mise à jour de l'historique des versions en fin de document.

---

## Table des Matières

1. [Présentation Générale & Objectifs du Projet](#1-présentation-générale--objectifs-du-projet)
2. [Stack Technologique & Environnement](#2-stack-technologique--environnement)
3. [Architecture Globale du Système](#3-architecture-globale-du-système)
4. [Modèle Conceptuel & Schéma de Base de Données](#4-modèle-conceptuel--schéma-de-base-de-données)
5. [Spécifications Fonctionnelles Détaillées (Catalogue des Features)](#5-spécifications-fonctionnelles-détaillées-catalogue-des-features)
   - [F1 — Authentification Directe par Mot de Passe / PIN Unique & Contrôle d'Accès](#f1--authentification-directe-par-mot-de-passe--pin-unique--contrôle-daccès)
   - [F2 — Caisse Tactile (POS) & Prise de Commande Multi-Services](#f2--caisse-tactile-pos--prise-de-commande-multi-services)
   - [F3 — Tarification Détail / Gros & Compteur Indépendant `GR-`](#f3--tarification-détail--gros--compteur-indépendant-gr-)
   - [F4 — Gestion des Clients, Remises & Suivi des Crédits](#f4--gestion-des-clients-remises--suivi-des-crédits)
   - [F5 — Suivi des Commandes, Préparation, Livraison & Règlement de Crédits](#f5--suivi-des-commandes-préparation-livraison--règlement-de-crédits)
   - [F6 — Impression Thermique Silencieuse, Étiquettes Cintres, QR Code & Reçu PDF](#f6--impression-thermique-silencieuse-étiquettes-cintres-qr-code--reçu-pdf)
   - [F7 — Tableau de Bord Administrateur & Analytique Financière](#f7--tableau-de-bord-administrateur--analytique-financière)
   - [F8 — Dossier 360° par Acteur, Charges Liées, Avances sur Salaire & Congés](#f8--dossier-360-par-acteur-charges-liées-avances-sur-salaire--congés)
   - [F9 — Administration du Catalogue, Prix, Rubriques & Paramètres Ticket](#f9--administration-du-catalogue-prix-rubriques--paramètres-ticket)
   - [F10 — Sauvegardes Automatisées & Restauration Base de Données](#f10--sauvegardes-automatisées--restauration-base-de-données)
   - [F11 — Application Desktop Electron & Mode Double (En Ligne / Secours Hors-Ligne)](#f11--application-desktop-electron--mode-double-en-ligne--secours-hors-ligne)
6. [Cartographie des Routes & API](#6-cartographie-des-routes--api)
7. [Sécurité, Intégrité des Données & Tests Automatisés](#7-sécurité-intégrité-des-données--tests-automatisés)
8. [Journal des Évolutions (Changelog Documentation)](#8-journal-des-évolutions-changelog-documentation)

---

## 1. Présentation Générale & Objectifs du Projet

**PARADOU POS (MSK DRY PLUS)** est une solution complète de gestion de point de vente (POS) et de suivi opérationnel dédiée aux **pressings, blanchisseries, teintureries et lavage de tapis**.

### Problématiques résolues :
- **Rapidité en caisse tactile :** Prise de commande fluide avec catalogue visuel organisé par public cible (*Homme, Femme, Enfant, Bébé, Cuir & Daim, Blanchisserie, Tapis*), sélection des couleurs, motifs, défauts et taches.
- **Traçabilité des vêtements :** Impression automatique d'étiquettes cintres (`45×34 mm`) avec code-barres et suivi pièce par pièce (prêt / livré / partiellement livré).
- **Gestion financière rigoureuse :** Journal de caisse réel au fil de l'eau (`order_payments`), distinction stricte entre *Chiffre d'Affaires Facturé* et *Total Encaissé*, suivi des *Commandes Livrées à Crédit* (créances clients), remises, et gestion des charges/salaires/avances.
- **Contrôle du personnel (Acteurs) :** Identification rapide par code unique, suivi complet des performances, avances sur salaire, congés et absences de chaque employé.
- **Continuité d'activité :** Fonctionnement aussi bien en serveur local autonome (Laragon + MySQL) qu'en architecture Cloud + Client Desktop Electron avec file de secours hors-ligne et synchronisation automatique.

---

## 2. Stack Technologique & Environnement

| Couche | Technologie / Outil | Rôle dans le projet |
| :--- | :--- | :--- |
| **Backend Web & API** | PHP `^8.3` / Laravel `^13.8` | Cœur applicatif MVC, API REST, transactions SQL, sécurité |
| **Base de Données** | MySQL `8.4` (`msk_dry_plus`) | Stockage relationnel principal (SQLite `:memory:` pour tests) |
| **Frontend Web** | Blade, Tailwind CSS, Vite, Vanilla JS | Interface tactile réactive, thème sombre/clair, modales dynamiques |
| **Graphiques** | Chart.js (`public/js/chart.min.js`) | Courbes d'évolution des ventes & répartition par services (100% hors-ligne) |
| **Génération PDF & QR** | `barryvdh/laravel-dompdf`, `simplesoftwareio/simple-qrcode` | Génération de reçus PDF `80mm` et QR codes scannables |
| **Client Desktop** | Electron `^33.2.1` (`paradou-pos-desktop`) | Fenêtre native, impression thermique silencieuse, détection réseau, secours offline |
| **Tests Automatisés** | PHPUnit `^12.5` (`tests/Feature/*`) | Vérification de non-régression des flux caisse, crédits, stats et API |
| **Environnement Windows** | Laragon (`PHP 8.3`, `MySQL 8.4`, `Node 22`) | Hébergement local clé en main (`Lancer_MSK_Caisse.bat`) |

---

## 3. Architecture Globale du Système

```mermaid
flowchart TB
    subgraph ClientDesktop["Poste de Caisse (Navigateur / Electron Desktop)"]
        UI["Interface Caisse & Gestion (Blade + JS)"]
        OfflineQueue["File Hors-Ligne (localStorage) + Cache Catalogue"]
        Preload["Electron Preload IPC (Impression Silencieuse & Ping)"]
    end

    subgraph BackendLaravel["Serveur Central Laravel (Localhost:8000 ou Cloud)"]
        Auth["LoginController (PIN / Mot de passe unique)"]
        Services["Services & Config (RubricsService, config/paradou.php)"]
        Checkout["CheckoutController & OrderController"]
        OrderMgmt["OrderManagementController & TicketPrintController"]
        Admin["DashboardController, ExpenseController, StaffLeaveController, Catalog, Prices, Backups"]
        PosApi["Api\PosApiController (/api/pos/*)"]
    end

    subgraph ViewsBlade["Vues Blade Modularisées (resources/views/)"]
        Partials["checkout/partials/, orders/partials/, admin/dashboard/partials/"]
    end

    subgraph Storage["Persistance & Fichiers"]
        MySQL[("MySQL 8.4 (msk_dry_plus)")]
        JsonCfg["JSON Settings (backup_settings.json, ticket_settings.json)"]
        DictFiles["Dictionnaires (.db) & Images Catalogue"]
        Backups["Dumps SQL (sauvegardes/)"]
    end

    UI --> Partials
    UI --> Auth
    UI --> Checkout
    UI --> OrderMgmt
    UI --> Admin
    UI --> Preload
    OfflineQueue -->|"Reconnexion / Sync"| PosApi
    Checkout --> Services
    Admin --> Services
    PosApi --> Services
    Services --> DictFiles
    Checkout --> MySQL
    OrderMgmt --> MySQL
    Admin --> MySQL
    PosApi --> MySQL
    Admin --> JsonCfg
    Admin --> Backups
```

---

## 4. Modèle Conceptuel & Schéma de Base de Données

### Diagramme Entité-Association (Principales Tables)

```mermaid
erDiagram
    USERS ||--o{ ORDERS : "crée (user_id)"
    USERS ||--o{ ORDER_PAYMENTS : "encaisse (user_id)"
    USERS ||--o{ EXPENSES : "enregistre (user_id)"
    USERS ||--o{ EXPENSES : "bénéficie (beneficiary_user_id)"
    USERS ||--o{ STAFF_LEAVES : "prend (user_id)"
    CLIENTS ||--o{ ORDERS : "passe"
    ORDERS ||--|{ ORDER_ITEMS : "contient"
    ORDERS ||--o{ ORDER_PAYMENTS : "reçoit"
    SERVICES ||--o{ ORDER_ITEMS : "tarife"
    GARMENT_TARGETS ||--o{ GARMENT_SUBCATEGORIES : "regroupe"
    GARMENT_TARGETS ||--o{ GARMENT_ITEMS : "classe"
    GARMENT_SUBCATEGORIES ||--o{ GARMENT_ITEMS : "affine"
    GARMENT_ITEMS ||--o{ SERVICE_PRICES : "possède prix"
    SERVICES ||--o{ SERVICE_PRICES : "définit"
```

### Description des Tables Métier

1. **`users`** : Opérateurs du magasin (`id`, `name`, `email`, `password` hashé Bcrypt devant être unique entre utilisateurs, `role` : `'admin'` ou `'cashier'`).
2. **`clients`** : Répertoire clients (`id`, `code` ex. `GUEST` ou `000001`, `name`, `phone`, `email`, `address`, `remarks`, `discount_percent`, `credit` cumulé).
3. **`services`** : Types de prestations (`id`, `name`, `code` ex. `pressing`, `blanchisserie`, `teinture`, `au_kilo`, `base_price`, `price`, `wholesale_price`, `sort_order`).
4. **`garment_targets`** : Segments/Publics cibles (`id`, `name`, `code`, `sort_order`).
5. **`garment_subcategories`** : Sous-catégories liées à un `garment_target_id`.
6. **`garment_items`** : Articles du catalogue (`id`, `garment_target_id`, `garment_subcategory_id`, `name`, `code`, `image_path`, `standard_weight`, `is_carpet`, `pieces_count`, `unit_type`, `default_price`, `sort_order`).
7. **`service_prices`** : Matrice tarifaire `(service_id, garment_item_id)` avec `price` (détail) et `wholesale_price` (tarif gros).
8. **`orders`** : Commandes/Tickets :
   - Identification : `id`, `uuid`, `ticket_number` (unique, ex. `001010` en détail ou `GR-0001` en gros), `pos_terminal_code`.
   - Acteurs & Flags : `client_id`, `user_id`, `status` (`pending`, `ready`, `partially_delivered`, `delivered`), `is_paid`, `is_express`, **`is_wholesale`**.
   - Dates : `order_date`, `target_delivery_date`, `actual_delivery_date`, `synced_at`.
   - Montants : `discount_percent`, `discount_type` (`percent` / `fixed`), `discount_amount`, `total_amount`, `total_weight`, `paid_amount`, `balance_amount`, `remarks`.
9. **`order_items`** : Lignes d'articles d'une commande (`order_id`, `service_id`, `garment_item_id`, `pieces`, `weight`, `length`, `width`, `area`, `is_measured`, `quantity`, `unit_price`, `total_price`, `colors` JSON, `defects` JSON, `stains` JSON, `is_ready`, `is_delivered`, `delivered_at`, `notes`).
10. **`order_payments`** : Journal chronologique réel de caisse (`order_id`, `user_id`, `amount`, `payment_type` : `'advance'` | `'delivery_balance'` | `'credit_settlement'`, `payment_method`, `payment_date`, `notes`).
11. **`expenses`** : Charges & Dépenses (`id`, `category`, `amount`, `user_id` [qui a saisi], **`beneficiary_user_id`** [employé concerné : avance/salaire/prime], `expense_date`, `notes`).
12. **`staff_leaves`** : Congés & Absences du personnel (`id`, `user_id`, `recorded_by`, `type`, `start_date`, `end_date`, `days_count`, `notes`).
13. **`daily_cash_registers`** : Ouverture/clôture journalière de caisse (`date`, `opening_cash`, `closing_cash`, `user_id`).
14. **Indexation Performance (`2026_12_17_000001_add_performance_indexes`) :** Index SQL dédiés sur `orders` (`order_date`, `status`, `payment_status`, `is_wholesale`, `delivered_at`, `balance_amount`, `(status, order_date)`, `(is_wholesale, ticket_number)`), `order_items` (`status`), `expenses` (`expense_date`, `category`), `clients` (`name`, `phone`, `credit`) et `garment_items` (`name`, `is_carpet`).

---

## 5. Spécifications Fonctionnelles Détaillées (Catalogue des Features)

### F1 — Authentification Directe par Mot de Passe / PIN Unique & Contrôle d'Accès
- **Connexion sans nom d'utilisateur :** L'écran `/login` ([LoginController.php](file:///c:/laragon/www/prod/app/Http/Controllers/Auth/LoginController.php), [login.blade.php](file:///c:/laragon/www/prod/resources/views/auth/login.blade.php)) présente un champ unique avec `autofocus` (*Code PIN / Mot de passe*).
- **Détection automatique :** Lors de la soumission, le système parcourt les utilisateurs et compare via `Hash::check()` pour identifier et connecter automatiquement le compte correspondant avec son rôle (`admin` ou `cashier`).
- **Unicité garantie :** Dans [UserController.php](file:///c:/laragon/www/prod/app/Http/Controllers/Admin/UserController.php), la création (`store`) et la modification (`update`) interdisent qu'un mot de passe/PIN soit déjà utilisé par un autre utilisateur. La modification d'un mot de passe Administrateur exige l'ancien mot de passe (`current_password`).
- **Séparation des droits (`RoleMiddleware`) :**
  - **Caissier :** Accès Caisse (`/`), Suivi des commandes (`/orders`), impression et API caisse. Remises limitées aux montants fixes (DA) ; pas d'accès au tarif Gros, ni à l'édition/suppression de commandes, ni aux pages `/admin/*`.
  - **Administrateur :** Accès complet à l'ensemble du système.
- *(Note technique : Le middleware `AutoLogoutOnInactivity` existe dans `app/Http/Middleware/AutoLogoutOnInactivity.php` avec seuils 2 min Admin / 10 min Caissier, actuellement désactivé sur demande dans `bootstrap/app.php`.)*

### F2 — Caisse Tactile (POS) & Prise de Commande Multi-Services
- **Catalogue hiérarchique & recherche rapide :** Filtrage par **Service** (*Pressing, Blanchisserie, Teinture, Au Kilo, ...*), **Public cible** (*Homme, Femme, ...*) et **Sous-catégorie**, avec barre de recherche et vignettes visuelles.
- **Modes de calcul spécialisés :**
  - **À la pièce :** Prix unitaire × quantité ; gestion des **articles multi-pièces** (`pieces_count`, ex. costume 2 pièces = 2 étiquettes cintres).
  - **Au Kilo (`au_kilo`) :** Saisie du poids réel ou standard (`standard_weight`), calcul au tarif kilo du service.
  - **Tapis (`is_carpet` / `m²`) :** Saisie des dimensions (`length × width = area` en `m²`) à la commande ou différée à la réception/mesure (`is_measured = false` -> total provisoire 0 DA jusqu'à mesure).
- **Rubriques descriptives par article :** Sélection visuelle (images) des **Couleurs**, **Motifs**, **Défauts**, **Taches** et notes libres.
- **Mode Express (`is_express`) :** Doublement automatique du prix unitaire (×2) et badge `Express` sur le ticket et les étiquettes.
- **Remises :** Par pourcentage (`%`, réservé Admin) ou montant fixe (`DA`).
- **Édition de commande (`admin` uniquement) :** Possible tant que la commande est au statut `pending`, avec resynchronisation de l'acompte dans `order_payments`.

### F3 — Tarification Détail / Gros & Compteur Indépendant `GR-`
- **Switch Détail / Gros (`setPricingMode`) :** Accessible aux administrateurs sur la caisse ([checkout/index.blade.php](file:///c:/laragon/www/prod/resources/views/checkout/index.blade.php)). Bascule instantanément les prix affichés et ceux du panier vers `wholesale_price` (ou fallback sur le prix standard si non défini).
- **Double compteur atomique indépendant (`Order::generateNextTicketNumber`) :**
  - **Commandes Détail (`is_wholesale = false`) :** Numérotation séquentielle sur 6 chiffres (`001009` → `001010`), en ignorant les tickets `GR-`.
  - **Commandes en Gros (`is_wholesale = true`) :** Préfixe **`GR-`** + compteur dédié sur 4 chiffres minimum (`GR-0001`, `GR-0002`, ...), totalement indépendant du compteur Détail.
- **Bascule dynamique & verrouillage SQL :** Le numéro affiché en caisse change immédiatement lors du clic sur `Détail` / `Gros`. Lors de la validation (`OrderController::store`), une transaction avec `lockForUpdate()` garantit l'unicité sans collision concurrente.

### F4 — Gestion des Clients, Remises & Suivi des Crédits
- **Client de passage (`GUEST`) & Clients enregistrés :** Recherche instantanée par nom, téléphone ou code client (`/api/clients/search`), création rapide depuis la caisse (`/api/clients`).
- **Remise permanente par client (`discount_percent`) :** Appliquée automatiquement à la sélection du client.
- **Calcul du solde & dettes (`credit`) :** Acompte versé à la commande (`paid_amount`), calcul automatique du reste à payer (`balance_amount`), et méthode `Client::getUnpaidCreditDetails()` pour alerter et afficher les créances antérieures sur le ticket.

### F5 — Suivi des Commandes, Préparation, Livraison & Règlement de Crédits
- **Filtrage avancé (`/orders`, [OrderManagementController.php](file:///c:/laragon/www/prod/app/Http/Controllers/OrderManagementController.php)) :**
  - Par statut : *Toutes, En cours (`pending`), Prêtes (`ready`), Partiellement livrées (`partially_delivered`), Livrées (`delivered`), **À Crédit (`credit`)***.
  - Par recherche multi-critères (numéro de ticket, nom/téléphone client, **nom de service** ou **nom d'article**), par plage de dates et par opérateur.
- **Workflow Atelier / Retrait :**
  - Pointage des articles prêts individuellement (`toggleItemReady`) ou en lot (`updateItemsReady`), faisant passer automatiquement la commande en `ready` lorsque tous les articles sont prêts.
  - Saisie/mise à jour des dimensions de tapis après dépôt (`updateCarpetDimensions`).
  - **Livraison totale ou partielle (`deliver`) :** Sélection des articles remis, encaissement optionnel du solde (créant une entrée `OrderPayment` de type `'delivery_balance'`), ou livraison sans paiement intégral transformant le ticket en **commande à crédit** (`isCredit()`).
  - **Règlement de crédit ultérieur (`settleCredit`) :** Encaissement total ou partiel d'une créance après livraison, avec écriture dans `order_payments` (`payment_type = 'credit_settlement'`) à la date et sous l'opérateur du jour.
- **Notification Client (`NotificationService`) :** Préparation de message WhatsApp/SMS avec récapitulatif du ticket et du solde restant.
- **Suppression sécurisée (Admin) :** Suppression unitaire ou groupée (`bulkDestroy`).

### F6 — Impression Thermique Silencieuse, Étiquettes Cintres, QR Code & Reçu PDF
- **Reçu Thermique Client (`80mm`, `/orders/{id}/print-ticket`) :** Affiche en-tête magasin, n° ticket (incluant `#GR-XXXX`), client, articles, options, remise, acompte, reste à payer, dettes antérieures, **conditions et message de pied de page personnalisables**, et **QR Code dynamique** pointant vers l'IP LAN du serveur (`/r/{ticket_number}/pdf`).
- **Étiquettes Cintres (`45×34 mm`, `/orders/{id}/print-tags`) :** Impression d'une étiquette par pièce (code-barres, n° ticket, client, article, indice `1/N`, Express/Gros, couleurs/taches/défauts). Possibilité d'impression groupée (`/orders/{id}/print-all`) ou choix du nombre d'étiquettes par popup avant impression.
- **Outil autonome d'étiquettes (`/tag-printer` / `/cintre`) :** Interface indépendante pour imprimer rapidement des étiquettes cintres sans dépendance base de données.
- **Reçu Numérique Public & PDF (`/r/{identifier}`, `/r/{identifier}/pdf`) :** Consultation mobile sans authentification via QR Code et téléchargement PDF via DomPDF.

### F7 — Tableau de Bord Administrateur & Analytique Financière
- **Filtres multi-dimensionnels (`/admin/dashboard`) :** Par **Service** (*Global, Blanchisserie, Teinture, Autres services*), **Acteur** (*Tous ou un employé précis*), et **Période** (*Aujourd'hui, Date précise, 7 derniers jours, Ce mois-ci, Cette année, Plage personnalisée, Toutes les données*).
- **6 Cartes KPI Principales :**
  1. **Chiffre d'Affaires Net** (montant facturé & nombre de tickets).
  2. **Total Encaissé** (basé sur le **journal réel `OrderPayment`** selon `payment_date` — reflète la caisse réelle du jour).
  3. **Reste à Encaisser** (global en cours & livrés).
  4. **Commandes en Crédit** (montant dû sur les commandes livrées/partiellement livrées non soldées, lien direct vers le suivi).
  5. **Total Dépenses** (avec bouton `+ Saisir`).
  6. **Bénéfice Réel** (`Total Encaissé - Total Dépenses`).
- **Graphiques & Analyses :** Courbe d'évolution des ventes (horaire, journalière ou mensuelle), camembert de répartition du CA par service, Top 5 clients, Analyse des remises (montant total, taux moyen, détail journalier), Suivi détaillé des créances clients (avec **Top clients à crédit** et colonne **Caissier responsable**).

### F8 — Dossier 360° par Acteur, Charges Liées, Avances sur Salaire & Congés
- **Charges attribuées à un employé (`beneficiary_user_id`) :** Lors de la saisie d'une charge (*Salaire employé, Avance sur salaire, Prime / Bonus, ...*), l'admin distingue qui a sorti l'argent (`user_id` = *Enregistré par*) et qui en bénéficie (`beneficiary_user_id` = *Employé concerné*).
- **Gestion des Congés & Absences (`staff_leaves`) :** Enregistrement de *Congé payé, Congé sans solde, Absence, Arrêt maladie, Jour de repos* ou motif personnalisé, avec calcul automatique du nombre de jours (`days_count`).
- **Tableau Comparatif « Performance par Acteur » (mode Global) :** Pour chaque utilisateur (cliquable pour ouvrir son dossier) : *Tickets, CA, Total Encaissé, Crédits Accordés, Avances / Salaires, Total Charges (`COALESCE(beneficiary_user_id, user_id)`), Congés / Abs., Bénéfice Réel*.
- **Dossier Complet Acteur (quand un acteur ex. `zineb` est sélectionné) :**
  - Synthèse complète : *Avances sur Salaire*, *Salaires & Primes* (+ cumul tout temps), *Sorties Caisse Saisies*, *Congés & Absences* (+ cumul tout temps), *Paiements Encaissés* (dont règlements de crédit), *Remises Accordées*.
  - Listes détaillées : *Charges & Dépenses liées* (en tant que bénéficiaire ou enregistreur), *Congés & Absences*, *25 derniers Tickets Émis* et *25 derniers Encaissements Reçus*.

### F9 — Administration du Catalogue, Prix, Rubriques & Paramètres Ticket
- **Catalogue (`/admin/catalog`) :** CRUD complet et réordonnancement (`reorder`) des Publics cibles, Sous-catégories, Services et Articles (avec upload photo, poids standard, nombre de pièces, flag tapis).
- **Matrice des Prix (`/admin/prices`) :** Édition unitaire, mise à jour groupée (`bulk-update`) des prix Détail & Gros, et tarif au kilo des services.
- **Rubriques / Dictionnaires (`/admin/rubrics`) :** Gestion des listes de *Couleurs, Défauts, Taches, Motifs* et images associées (`/option-image/{type}/{name}`).
- **Conditions & Pied de Ticket (`/admin/ticket-settings`) :** Personnalisation persistée dans `storage/app/ticket_settings.json` et mise en cache.

### F10 — Sauvegardes Automatisées & Restauration Base de Données
- **Service `DatabaseBackupService` :** Utilise `mysqldump.exe` (détection auto Laragon/PATH) pour exporter la base `msk_dry_plus` vers un dossier configurable (`sauvegardes/` par défaut, paramétrable via `storage/app/backup_settings.json`).
- **Interface Admin (`/admin/backups` & modale rapide) :** Déclenchement en 1 clic, choix du dossier (ex. clé USB / dossier cloud), liste et téléchargement des fichiers `.sql` horodatés (`paradou_backup_YYYY-MM-DD_HHhMMsSS.sql`).
- **Commande CLI :** `BackupDatabaseCommand` et script `Sauvegarder_Base_De_Donnees.bat` / `2_Importer_Base_De_Donnees.bat`.

### F11 — Application Desktop Electron & Mode Double (En Ligne / Secours Hors-Ligne)
- **Wrapper Electron (`paradou-pos-desktop`) :**
  - Nettoyage automatique des cookies de session à l'ouverture et fermeture pour garantir une connexion opérateur propre.
  - Impression thermique silencieuse via IPC (`pos:silent-print`, format `80mm` pour tickets et `45×34 mm` pour étiquettes cintres sans dialogue Windows).
  - Configuration locale (`pos-config.json`) : URL serveur, code terminal, imprimantes ticket/cintre, mode kiosque.
- **Mode Secours Hors-Ligne & Synchronisation Cloud (`PosApiController`) :**
  - Watchdog réseau (`pos:ping-cloud` → `/api/pos/ping`) avec indicateur pastille vert/rouge/orange dans l'en-tête.
  - En cas de coupure réseau lors de la validation en caisse, la commande avec UUID est stockée dans `localStorage` (`pos_pending_offline_orders`) et synchronisée automatiquement via `/api/pos/sync/orders` (avec idempotence sur `uuid`) dès le retour de la connexion.
  - Bootstrap catalogue/clients (`/api/pos/bootstrap`) et delta pull (`/api/pos/sync/pull`).

---

## 6. Cartographie des Routes & API

| Zone | Préfixe / Routes principales | Contrôleur | Accès |
| :--- | :--- | :--- | :--- |
| **Licence Hors-Ligne** | `/license/activate` (`GET`, `POST`) | `LicenseController` | Public (Exempt `CheckLicense`) |
| **Authentification** | `/login`, `/logout` | `Auth\LoginController` | Public / Auth |
| **Reçus Publics QR** | `/r/{identifier}`, `/r/{identifier}/pdf` | `TicketPrintController` | Public |
| **Caisse Tactile** | `/`, `/orders` (POST) | `CheckoutController`, `OrderController` | Auth (Admin + Caissier) |
| **Suivi & Impression** | `/orders`, `/orders/{id}/print-*` | `OrderManagementController`, `TicketPrintController` | Auth |
| **API Interne Caisse** | `/api/clients/*`, `/api/orders/*`, `/api/order-items/*` | `ClientApiController`, `OrderManagementController` | Auth |
| **Administration** | `/admin/dashboard`, `/admin/users`, `/admin/clients`, `/admin/expenses`, `/admin/leaves`, `/admin/prices`, `/admin/catalog`, `/admin/rubrics`, `/admin/backups`, `/admin/ticket-settings` | `Admin\*Controller` | `role:admin` |
| **API Sync Desktop** | `/api/pos/ping`, `/api/pos/bootstrap`, `/api/pos/sync/*` | `Api\PosApiController` | API |

---

## 7. Sécurité, Intégrité des Données & Tests Automatisés

- **Transactions atomiques (`DB::transaction`) & verrous (`lockForUpdate`) :** Utilisés à la création/modification de commande, à l'attribution des numéros de tickets (`000001` et `GR-0001`), aux livraisons et règlements de crédits.
- **Hachage & Protection CSRF :** Mots de passe hashés Bcrypt (12 rounds), jetons CSRF sur tous les formulaires Web, requêtes Eloquent paramétrées contre les injections SQL.
- **Protection Licence Hors-Ligne (`LicenseService` & `CheckLicense`) :** signature asymétrique **Ed25519** (`sodium`) liée à l'empreinte matérielle Windows (`PRDO-XXXX-XXXX-XXXX` via `MachineGuid` + `Win32_ComputerSystemProduct.UUID`), activée par `PARADOU_LICENSE_ENFORCED=true` dans les packages clients, et encodage/obfuscation des couches critiques dans `scripts/package_client_release.php`.
- **Suite de Tests Automatisés (`tests/Feature/`) :**
  - `TicketNumberAssignmentTest` (compteurs séquentiels Détail et Gros `GR-`)
  - `ActorDashboardStatsTest` (avances liées, congés, dossier 360° acteur)
  - `ExpenseManagementTest` (ajout/suppression charges et catégories personnalisées)
  - `LicenseActivationTest` (Code Machine, signature Ed25519, blocage copie autre PC, expiration)
  - `CashierWorkflowTest`, `AdminWorkflowTest`, `OrderCreditTest`, `CarpetMeasurementTest`, `KiloServiceTest`, `MultiPieceGarmentTest`, `CatalogCarpetItemTest`, `BackupTest`, `PublicReceiptTest`, `PosApiTest`, `SessionInactivityTest`, `PerformanceAndCacheTest`.

---

## 8. Journal des Évolutions (Changelog Documentation)

| Date | Version | Modifications / Features ajoutées |
| :--- | :--- | :--- |
| **2026-07 – 2026-10** | `v1.0 – v1.4` | Socle Laravel POS, catalogue multi-services (pièce, kilo, tapis m², multi-pièces), tarifs Détail/Gros, journal réel `order_payments`, reçus QR/PDF, suivi commandes/crédits, client Electron & sync offline, sauvegardes DB, recherche par service/article. |
| **2026-11-29** | `v1.5` | Intégration complète des **Commandes à Crédit** dans le Dashboard Admin (KPI, colonne par acteur, top débiteurs, colonne caissier). **Authentification directe par mot de passe/PIN unique** (suppression du champ username + unicité dans `UserController`). Ajout des coordonnées Hadi Brikci dans le footer. |
| **2026-12-14** | `v1.6` | **Dossier 360° par Acteur** : ajout `beneficiary_user_id` sur `expenses` (avances sur salaire, salaires, primes), nouvelle table `staff_leaves` (congés & absences), vue complète des tickets/paiements/charges/congés par acteur. **Compteur indépendant `GR-0001`** (`is_wholesale`) pour les commandes en gros. |
| **2026-12-16** | `v1.6.1` | Formalisation du **Cahier des Charges (`documentation/CAHIER_DES_CHARGES_ET_ARCHITECTURE.md`)**, du **Manuel d'Utilisation (`documentation/MANUEL_UTILISATION.md`)** et de la règle de maintenance documentaire (`AGENTS.md`). |
| **2026-12-16** | `v1.6.2` | **Nettoyage Lots A1, A2 & A3 :** suppression de `scratch/` (185 fichiers), des exports catalogue redondants (`.txt`, `.twt`, `.json`, `dump.php`, `devis_paradou.html`, `welcome.blade.php`), des ~1 141 images orphelines dans `public/images/` (migration de l'image `Abrouk` vers `images/catalog/`), et archivage compressé dans `documentation/archives/legacy_archives.zip`. |
| **2026-12-16** | `v1.7.0` | **Refactoring Code Lot B (B1, B2, B3) :** création de `App\Services\RubricsService` et `config/paradou.php` (suppression de la duplication et des chemins personnels codés en dur across `CheckoutController`, `Admin\RubricsController`, `Api\PosApiController`) ; découpage en helpers dédiés de `Admin\DashboardController` et `OrderController` (`store`/`update` unifiés) ; activation propre de `AutoLogoutOnInactivity` via `AUTO_LOGOUT_ENABLED=false` ; extraction des modales de `checkout/index.blade.php`, `orders/index.blade.php` et `admin/dashboard.blade.php` vers `partials/`. |
| **2026-12-17** | `v1.8.0` | **Optimisation Performance & Consolidation Tests (70/70) :** création de `App\Services\CatalogCacheService` (cache JSON du catalogue + invalidation automatique par hooks Eloquent dans `AppServiceProvider`), mise en cache des chemins d'icônes dans `RubricsService`, en-têtes `Cache-Control: public, max-age=86400` sur `/option-image/*`, migration d'indexation MySQL (`add_performance_indexes`), rendu paresseux des onglets `/admin/prices` (`11,4 Mo → 2,1 Mo`), allègement `itemsMap` sur `/admin/catalog`, `DocumentFragment` + debounce recherche client (`150 ms` + `AbortController`) sur la caisse, et mise à jour des tests (`70/70` réussis, `497` assertions). |
| **2026-12-20** | `v1.0` | **Épuration Écran Connexion & Badge Version (`config/paradou.php`) :** nettoyage des textes redondants sur `auth/login.blade.php` (`Mot de Passe` uniquement, suppression mentions PIN / détection / déconnexion auto), ajout du badge dynamique `v1.0` (`APP_VERSION`) dans le pied de page de connexion et du layout principal (`layouts/app.blade.php`). |
| **2026-12-20** | `v1.1-dev` | **Système de Licence Hors-Ligne (Ed25519 + Empreinte Matérielle) & Socle SQL Client :** création de `App\Services\LicenseService`, `CheckLicense`, `LicenseController`, vue `resources/views/license/activate.blade.php`, commande privée `php artisan license:issue` + `Generer_Cle_Licence_Client.bat`, renforcement du packager `scripts/package_client_release.php` (`PARADOU_LICENSE_ENFORCED=true`, exclusions secrets/outil de signature, encodage/obfuscation des couches critiques, migrations auto à l'import/démarrage), régénération propre de `database.sql` (31 migrations, 368 articles, 0 commande test, un seul compte `Admin` / `123456`) et ajout de `LicenseActivationTest`. |
