# Manuel d'Utilisation — PARADOU POS (MSK DRY PLUS)

> **Guide Opérationnel Pas-à-Pas (Caissiers, Gérants & Administrateurs)**  
> **Application :** PARADOU POS / MSK DRY PLUS  
> **Conception & Support :** Hadi Brikci (`0659219309` / `0775794463` • `hadibrikci@yahoo.com`)  
> **Dernière mise à jour :** 16 Décembre 2026  

---

> [!NOTE]
> Ce manuel accompagne le document [CAHIER_DES_CHARGES_ET_ARCHITECTURE.md](CAHIER_DES_CHARGES_ET_ARCHITECTURE.md). Chaque nouvelle fonctionnalité ajoutée à l'application doit être ajoutée ici avec sa procédure d'utilisation étape par étape.

---

## Table des Matières

1. [Démarrage de l'Application & Connexion par Code Unique](#1-démarrage-de-lapplication--connexion-par-code-unique)
2. [Prendre une Commande en Caisse (Mode Détail, Gros & Express)](#2-prendre-une-commande-en-caisse-mode-détail-gros--express)
3. [Cas Spéciaux : Service Au Kilo, Tapis (m²) & Articles Multi-Pièces](#3-cas-spéciaux--service-au-kilo-tapis-m²--articles-multi-pièces)
4. [Clients, Remises, Acompte & Impression (Tickets / Étiquettes Cintres)](#4-clients-remises-acompte--impression-tickets--étiquettes-cintres)
5. [Suivi des Commandes, Préparation, Livraison & Crédits](#5-suivi-des-commandes-préparation-livraison--crédits)
6. [Tableau de Bord Administrateur & Statistiques Financières](#6-tableau-de-bord-administrateur--statistiques-financières)
7. [Suivi d'un Employé : Avances sur Salaire, Charges, Congés & Dossier 360°](#7-suivi-dun-employé--avances-sur-salaire-charges-congés--dossier-360)
8. [Administration du Magasin (Utilisateurs, Clients, Catalogue, Prix, Rubriques, Tickets)](#8-administration-du-magasin-utilisateurs-clients-catalogue-prix-rubriques-tickets)
9. [Sauvegardes de la Base de Données & Restauration](#9-sauvegardes-de-la-base-de-données--restauration)
10. [Configuration Imprimantes, Reçu QR Mobile & Mode Hors-Ligne](#10-configuration-imprimantes-reçu-qr-mobile--mode-hors-ligne)

---

## 1. Démarrage de l'Application & Connexion par Code Unique

### Étape 1 : Lancer l'application
- Double-cliquez sur le raccourci **« Paradou POS Caisse »** (ou sur `Lancer_MSK_Caisse.bat` dans le dossier du projet).
- Le système démarre automatiquement MySQL et le serveur local (`http://localhost:8000`) puis ouvre l'interface caisse.

### Étape 2 : Se connecter (Authentification directe sans nom d'utilisateur)
1. Sur l'écran de connexion (`/login`), le curseur est automatiquement placé dans le champ **Mot de Passe**.
2. Saisissez simplement **votre mot de passe** (sur une nouvelle installation client, le compte administrateur initial **`Admin`** utilise le mot de passe **`123456`** ; utilisez l'icône œil 👁️ si besoin pour vérifier la saisie).
3. Appuyez sur **Entrée** ou cliquez sur **Connexion →**.
4. **Le système détecte automatiquement votre profil** (Admin ou Caissier) et vous redirige vers la caisse tactile.
   - Si le code n'appartient à aucun compte, le message *« Mot de passe incorrect. »* s'affiche.
5. Pour changer d'opérateur, cliquez sur l'icône de déconnexion en haut à droite de la barre supérieure.

---

## 2. Prendre une Commande en Caisse (Mode Détail, Gros & Express)

### Étape 1 : Choisir le tarif (Administrateur uniquement)
- En haut à droite du panneau catalogue, le sélecteur **Tarif** permet de choisir :
  - **Détail** *(par défaut)* : applique les prix standards et attribue un numéro de ticket normal (`001010`, `001011`, ...).
  - **Gros** *(bouton ambre)* : applique les tarifs gros (`wholesale_price`) sur tout le catalogue et bascule automatiquement vers le compteur spécial **`GR-0001`**, `GR-0002`, ...

### Étape 2 : Sélectionner les articles
1. Choisissez le **Service** souhaité (ex. *Pressing, Blanchisserie, Teinture, Au Kilo*).
2. Filtrez par **Public cible** (*Homme, Femme, Enfant, ...*) et/ou **Sous-catégorie**, ou utilisez la barre de recherche.
3. Cliquez sur un article :
   - La fenêtre d'options s'ouvre pour sélectionner (optionnel) : **Couleurs**, **Motifs**, **Défauts**, **Taches** et une **Note**.
   - Ajustez la quantité puis validez pour ajouter l'article au panier (à droite).

### Étape 3 : Mode Express (Optionnel)
- Dans le panier, cochez **Express (×2)** si la commande est urgente : les prix unitaires sont automatiquement doublés et le ticket/les étiquettes afficheront le badge **Express**.

### Étape 4 : Modifier une commande en cours *(Administrateur uniquement)*
- Depuis **Suivi Commandes**, ouvrez une commande au statut **En cours (`pending`)** et cliquez sur **Modifier**.
- Le panier se recharge avec les articles, le client, le mode (*Détail* ou *Gros* / `GR-xxxx`) et l'acompte existant. Validez pour enregistrer les changements.

---

## 3. Cas Spéciaux : Service Au Kilo, Tapis (m²) & Articles Multi-Pièces

### A. Lavage Au Kilo
1. Sélectionnez le service **Au Kilo**.
2. Ajoutez les vêtements concernés (ou l'article au kilo) et renseignez le **poids total en kg** (ou laissez le poids standard estimé s'additionner).
3. Le montant se calcule automatiquement selon le tarif au kilo configuré (Détail ou Gros).

### B. Tapis (Facturation au m²)
1. Lorsqu'un article est marqué **Tapis (`m²`)** :
   - **Si vous connaissez les dimensions tout de suite :** saisissez la **Longueur** et la **Largeur** → la surface (`m²`) et le prix se calculent automatiquement.
   - **Si le tapis sera mesuré plus tard à l'atelier :** cochez/laissez l'option non mesurée (`À mesurer`). Le prix reste provisoirement à `0 DA` et pourra être complété dans **Suivi Commandes** dès la prise de mesure.

### C. Articles Multi-Pièces (ex. Costume 2 ou 3 pièces)
- Pour un article configuré avec `pieces_count > 1` (ex. *Costume 2 pièces*), l'ajout au panier crée automatiquement le bon nombre de pièces pour l'impression des **étiquettes cintres** (ex. `1/2`, `2/2`).

---

## 4. Clients, Remises, Acompte & Impression (Tickets / Étiquettes Cintres)

### Étape 1 : Associer un client
1. Cliquez sur le sélecteur **Client** (par défaut *Client Passage*).
2. Recherchez un client existant par **nom, téléphone ou code**, ou cliquez sur **+ Nouveau Client** pour l'enregistrer instantanément.
3. Si le client possède une **remise permanente (%)**, elle s'applique automatiquement.

### Étape 2 : Remise & Acompte
1. **Remise :**
   - *Caissier :* peut appliquer une remise en **montant fixe (DA)**.
   - *Administrateur :* peut appliquer une remise en **Pourcentage (%)** ou en **Montant fixe (DA)**.
2. **Montant versé (Acompte) :** Saisissez le montant payé par le client au dépôt (ex. `0 DA`, acompte partiel, ou montant total). Le **Reste à payer** est calculé en temps réel.
3. **Date de livraison prévue :** Par défaut `J+2`, modifiable selon le besoin.

### Étape 3 : Validation & Impression
1. Cliquez sur **Valider la commande** (cochez *Ne pas imprimer* uniquement si vous ne souhaitez aucune impression).
2. Selon votre configuration imprimante :
   - Le **Ticket client (`80mm`)** s'imprime avec le QR Code de suivi.
   - Une fenêtre peut vous demander de confirmer le **nombre d'étiquettes cintres (`45×34 mm`)** à imprimer.
3. Le numéro de ticket suivant s'incrémente automatiquement (`001011` en Détail, ou `GR-0002` en Gros).

---

## 5. Suivi des Commandes, Préparation, Livraison & Crédits

Accédez à l'onglet **Suivi Commandes** (`/orders`).

### A. Rechercher & Filtrer
- **Filtres de statut :** *Toutes*, *En cours*, *Prêtes*, *Partiellement livrées*, *Livrées*, **À Crédit (Créances)**.
- **Barre de recherche :** Saisissez un **n° de ticket** (`001009` ou `GR-0001`), un **nom/téléphone client**, un **nom de service** (ex. *Teinture*) ou un **nom d'article** (ex. *Costume*).
- **Filtres Date & Opérateur :** Affinez par plage de dates ou par caissier.

### B. Préparation en atelier (Marquer Prêt)
1. Cliquez sur une commande pour ouvrir son détail.
2. Cochez chaque article terminé (ou cliquez sur **Tout marquer prêt**).
3. Dès que tous les articles sont prêts, le statut passe automatiquement à **Prête (`ready`)**.
4. *(Tapis)* Si un tapis n'avait pas encore ses dimensions, renseignez sa Longueur × Largeur directement depuis la ligne de l'article pour mettre à jour le total de la commande.

### C. Prévenir le client (WhatsApp / SMS)
- Depuis le détail de la commande prête, cliquez sur le bouton **WhatsApp / Notifier** : le message pré-rempli inclut le numéro de ticket et le reste à régler éventuel.

### D. Livraison (Totale, Partielle ou à Crédit)
1. Cliquez sur **Livrer la commande**.
2. Cochez les articles effectivement remis au client (si seulement une partie est remise, le statut passera à **Partiellement livrée**).
3. Saisissez le **montant encaissé lors de cette livraison** :
   - Si le solde devient `0 DA` → commande **Soldée & Livrée**.
   - Si le client emporte ses vêtements sans payer la totalité (`balance_amount > 0`) → la commande devient une **Commande à Crédit (Créance)** visible dans le filtre **À Crédit** et dans le Dashboard Admin.

### E. Régler un Crédit ultérieurement
1. Filtrez sur **À Crédit** dans **Suivi Commandes** (ou cliquez sur le bouton œil depuis le tableau des créances du Dashboard Admin).
2. Ouvrez le ticket concerné et cliquez sur **Régler le crédit**.
3. Saisissez le montant versé : un paiement de type `credit_settlement` est ajouté dans la caisse du jour sous le nom de l'opérateur qui encaisse.

---

## 6. Tableau de Bord Administrateur & Statistiques Financières

Accédez à **Dashboard Admin** (`/admin/dashboard`).

### Étape 1 : Choisir vos filtres en haut
- **Service :** *Tout le magasin*, *Blanchisserie uniquement*, *Teinture uniquement*, ou *Autres services*.
- **Acteur :** *Tous les acteurs* ou un **employé précis** (ex. `zineb`).
- **Période :** *Aujourd'hui*, *Date précise*, *7 derniers jours*, *Ce mois-ci*, *Cette année*, *Plage de dates* ou *Toutes les données*.

### Étape 2 : Lire les 6 indicateurs clés (KPI)
1. **Chiffre d'Affaires Net :** Total des commandes émises sur la période.
2. **Total Encaissé :** Somme réelle encaissée en caisse sur la période (acomptes + soldes à la livraison + règlements de crédits encaissés pendant la période).
3. **Reste à Encaisser :** Solde global non encore perçu (commandes en cours + livrées).
4. **Commandes en Crédit :** Créances clients sur les commandes déjà livrées (avec accès rapide **Suivi** et ancre **Voir détail**).
5. **Total Dépenses :** Somme des charges/salaires/avances enregistrées sur la période.
6. **Bénéfice Réel :** `Total Encaissé - Total Dépenses`.

### Étape 3 : Analyser les graphiques & tableaux
- **Évolution des ventes** & **Répartition par service** (Graphiques Chart.js).
- **Performance par Acteur :** Comparaison de tous les caissiers/admins (Tickets, CA, Encaissé, Crédits accordés, Avances/Salaires, Total Charges, Congés/Abs., Bénéfice Réel).
- **Commandes Livrées à Crédit :** Top clients débiteurs en badges + tableau détaillé des tickets non soldés avec caissier responsable.
- **Analyse des Remises :** Total remisé, taux moyen et répartition journalière.

---

## 7. Suivi d'un Employé : Avances sur Salaire, Charges, Congés & Dossier 360°

### A. Enregistrer une Avance sur Salaire, un Salaire ou une Charge
1. Cliquez sur **+ Nouvelle Charge / Avance** (en haut du Dashboard ou dans la section Charges).
2. Saisissez le **Montant (DA)**.
3. Choisissez le **Motif / Catégorie** (*Avance sur salaire*, *Salaire employé*, *Prime / Bonus*, *Loyer*, *Facture Sonelgaz / Eau*, *Produits*, *Autre motif personnalisé...*).
4. **Important — Champ « Employé / Acteur concerné » :**
   - S'il s'agit d'une **avance sur salaire, d'un salaire ou d'une prime pour un employé** (ex. Zineb), sélectionnez **Zineb** dans *Employé / Acteur concerné*, même si c'est vous (l'Admin) qui saisissez l'opération dans *Enregistré par*.
   - S'il s'agit d'une facture ou dépense du magasin, laissez **Aucun (Charge générale du magasin)**.
5. Vérifiez la **Date**, ajoutez une note si utile, et cliquez sur **Enregistrer la charge**.

### B. Enregistrer un Congé ou une Absence
1. Cliquez sur **+ Congé / Absence** (en haut du Dashboard ou dans la section Congés).
2. Sélectionnez l'**Employé concerné**.
3. Choisissez le **Type** (*Congé payé, Congé sans solde, Absence, Arrêt maladie, Jour de repos* ou *Autre motif*).
4. Choisissez les dates **Du** et **Au** : le nombre de **Jours** se calcule automatiquement (modifiable manuellement, ex. `0.5` pour une demi-journée).
5. Ajoutez un commentaire optionnel et cliquez sur **Enregistrer**.

### C. Consulter tout ce qui concerne un employé (Dossier Acteur 360°)
1. Dans le filtre **Acteur** en haut du Dashboard, sélectionnez l'employé (ex. **zineb**) — ou cliquez directement sur son nom dans le tableau **Performance par Acteur**.
2. Un panneau dédié **Dossier Acteur : zineb** s'affiche immédiatement avec :
   - **Avances sur Salaire** reçues sur la période.
   - **Salaires & Primes** (+ cumul tout temps).
   - **Sorties Caisse Saisies** par elle pour la boutique.
   - **Congés & Absences** (jours sur la période + cumul tout temps).
   - **Paiements Encaissés** (nombre d'opérations et montant des règlements de crédit encaissés).
   - **Remises Accordées**.
   - En bas de page : ses **Charges & Avances**, ses **Congés**, ses **25 derniers Tickets Émis** et ses **25 derniers Encaissements Reçus**.

---

## 8. Administration du Magasin (Utilisateurs, Clients, Catalogue, Prix, Rubriques, Tickets)

Depuis le menu **Gestion** dans la barre supérieure *(Administrateur uniquement)* :

1. **Gestion Caissiers (`/admin/users`) :**
   - Créer, modifier ou supprimer des comptes (`admin` ou `cashier`).
   - Chaque compte doit avoir un **mot de passe / code PIN unique** (le système refuse les doublons pour permettre la connexion directe sans username).
   - La modification du mot de passe d'un administrateur demande l'ancien mot de passe.
2. **Gestion Clients (`/admin/clients`) :**
   - Consulter la liste des clients, modifier leurs coordonnées, leur taux de remise permanent (%) ou ajuster leur solde.
3. **Catégories & Articles (`/admin/catalog`) :**
   - Ajouter/modifier/supprimer/réordonner les Publics cibles, Sous-catégories, Services et Articles (photo, poids standard, nombre de pièces, tapis `m²`).
4. **Gestion des Prix (`/admin/prices`) :**
   - Définir ou modifier en masse les prix **Détail** et **Gros (`wholesale_price`)** de chaque article par service, ainsi que les prix au kilo.
5. **Rubriques (Dicos) (`/admin/rubrics`) :**
   - Ajouter/éditer les valeurs des dictionnaires **Couleurs, Défauts, Taches, Motifs** et associer leurs images.
6. **⚙️ Conditions Reçu :**
   - Personnaliser le texte des conditions générales et le message de pied de page imprimés sur les tickets clients.

---

## 9. Sauvegardes de la Base de Données & Restauration

### Faire une sauvegarde depuis l'interface
1. Cliquez sur **💾 Sauvegardes DB** (en haut du Dashboard Admin ou dans **Gestion > Sauvegardes Base**).
2. *(Optionnel)* Configurez le dossier de destination (par défaut `sauvegardes/` dans le projet ; vous pouvez pointer vers une clé USB ou un dossier synchronisé).
3. Cliquez sur **Lancer une sauvegarde maintenant** : un fichier horodaté `paradou_backup_AAAA-MM-JJ_HHhMMsSS.sql` est généré.
4. Vous pouvez télécharger n'importe quelle sauvegarde directement depuis la liste.

### Faire une sauvegarde ou restauration via script Windows
- **Sauvegarder :** Double-cliquez sur `Sauvegarder_Base_De_Donnees.bat`.
- **Restaurer :** Double-cliquez sur `2_Importer_Base_De_Donnees.bat` (ou importez un fichier `.sql` via `mysql -u root < fichier.sql`).

---

## 10. Configuration Imprimantes, Reçu QR Mobile & Mode Hors-Ligne

### A. Configurer les imprimantes (Mode Desktop Electron)
1. Cliquez sur l'icône **Imprimante 🖨️** dans la barre supérieure droite.
2. Sélectionnez l'**Imprimante Reçu (`80mm`)** et l'**Imprimante Étiquettes Cintres (`45×34 mm`)**.
3. Choisissez si l'impression des étiquettes demande confirmation du nombre ou imprime directement.

### B. Reçu Numérique via QR Code
- Le QR Code imprimé sur chaque ticket pointe vers `http://<IP-LOCALE-PC>:8000/r/<N°-TICKET>/pdf`.
- Tout smartphone connecté au même Wi-Fi que la caisse peut scanner le QR Code pour afficher/télécharger le reçu PDF.

### C. Mode Double En Ligne / Hors-Ligne (Application Desktop)
- La pastille ronde en haut à droite indique l'état de la connexion au serveur :
  - **Vert :** Connecté.
  - **Rouge :** Hors-ligne — les nouvelles commandes validées sont mises en sécurité dans la file locale (`localStorage`) avec un badge compteur.
  - **Orange :** Synchronisation automatique en cours vers le serveur dès que le réseau revient (cliquez sur la pastille pour forcer une vérification manuelle).

---

## 11. Activation & Gestion des Licences Hors-Ligne (Déploiement Client)

Les builds exportés pour les clients (`PARADOU_LICENSE_ENFORCED=true`) protègent l'application contre la copie sur un autre ordinateur sans autorisation, même sans connexion Internet.

### A. Côté Poste Client (Première installation ou nouvel ordinateur)
1. Au premier lancement (`http://127.0.0.1:8000`), l'application redirige automatiquement vers l'écran **Activation de Licence** (`/license/activate`).
2. Copiez le **Code Machine** affiché (format `PRDO-XXXX-XXXX-XXXX`) et transmettez-le au développeur.
3. Collez la clé reçue (`PARADOU1....`) ou importez le fichier `.key`, puis cliquez sur **Activer la Licence**.
4. L'application se débloque immédiatement sur ce PC (`storage/app/license.key`). Toute copie du dossier sur un autre ordinateur affichera une erreur `machine_mismatch` et demandera une nouvelle clé dédiée.

### B. Côté Développeur (Génération de clé sur votre PC maître)
1. Double-cliquez sur `Generer_Cle_Licence_Client.bat` (ou lancez `php artisan license:issue`).
2. Saisissez le **Code Machine** (`PRDO-XXXX-XXXX-XXXX`) transmis par le client, le nom du pressing, et une durée éventuelle (ou laissez vide pour illimitée).
3. L'outil génère et signe la clé hors-ligne avec votre clé privée (`storage/app/private/license_master_key.secret`, jamais livrée au client) et sauvegarde une copie dans `licences_clients/`.
