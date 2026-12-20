# Guide d'Installation Hors Ligne - MSK DRY PLUS

Ce guide explique étape par étape comment installer et configurer l'application chez votre client pour une utilisation 100% hors ligne et autonome.

---

## 1. Prérequis sur le PC du Client

* **Système d'exploitation** : Windows 10 ou Windows 11 (64 bits).
* **Navigateur** : Microsoft Edge (déjà intégré à Windows) ou Google Chrome.
* **Environnement Serveur** : Laragon Full 64 bits (sur `C:\laragon`).
* *Note : Node.js, Git et Composer ne sont **PAS** nécessaires sur le PC du client car les dépendances et fichiers du site sont déjà présents.*

---

## 2. Étapes d'Installation chez le Client (Si Laragon est déjà présent)

Puisque le client a déjà Laragon, vous n'avez besoin que de **4 étapes simples de 30 secondes** :

### Étape 1 : Copier le dossier
1. Copiez le dossier généré **`Paradou_Client_Production`** (vous pouvez le renommer en **`Paradou`**).
2. Collez-le dans le répertoire `www` de Laragon :  
   👉 `C:\laragon\www\Paradou`
3. Ouvrez Laragon et cliquez sur le bouton **« Tout Démarrer »** (pour que MySQL soit actif).

---

### Étape 2 : Installer l'Application Desktop Electron (1 clic)
1. Ouvrez le dossier `C:\laragon\www\Paradou\`.
2. Double-cliquez sur :  
   👉 **`1_Installer_Application_Desktop.bat`**
3. Cliquez sur *Suivant* / *Installer*. L'application tactile native s'installe en quelques secondes.

---

### Étape 3 : Importer la Base de Données (1 clic)
1. Toujours dans le dossier `C:\laragon\www\Paradou\`.
2. Double-cliquez simplement sur :  
   👉 **`2_Importer_Base_De_Donnees.bat`**  
*(Le script détecte MySQL automatiquement et importe tout le catalogue, les rubriques et les utilisateurs sans taper aucune commande).*

---

### Étape 4 : Créer le Raccourci sur le Bureau (1 clic)
1. Double-cliquez sur :  
   👉 **`3_Creer_Raccourci_Bureau.bat`**
2. Le raccourci officiel **« Paradou POS - Caisse »** avec l'icône de l'application apparaît sur le Bureau.

---

### Étape 5 : Brancher l'Imprimante Thermique (Optionnel)
1. Branchez votre imprimante thermique 80mm en USB.
2. Dans Windows, définissez-la comme **« Imprimante par défaut »** (Format 80 mm).
3. L'application Electron gère l'impression silencieuse directe sans fenêtre de dialogue.

---

## 3. Utilisation au Quotidien

* **Pour lancer l'application** : Double-cliquez simplement sur le raccourci **« MSK DRY PLUS - Caisse »** sur le Bureau.
  * Les services locaux se lancent automatiquement en arrière-plan sans aucune fenêtre noire.
  * L'application s'ouvre directement en plein écran en mode Application dédiée tactile.

* **Pour sauvegarder les données** :
  * Double-cliquez sur **`Sauvegarder_Base_De_Donnees.bat`**.
  * Un fichier horodaté est automatiquement créé dans le dossier `sauvegardes/` (pratique pour copier sur clé USB).

* **Pour le démarrage automatique (Optionnel)** :
  * Si le client souhaite que la caisse s'ouvre toute seule dès qu'il allume son ordinateur, double-cliquez sur **`Installer_Demarrage_Auto.bat`** et tapez `O`.

---

## 4. Comptes Utilisateurs par Défaut

* **Administrateur** :
  * Identifiant : `admin` (ou `admin@paradou.com`)
  * Mot de passe : `password`
* **Caissier** :
  * Identifiant : `caissier` (ou `caissier@paradou.com`)
  * Mot de passe : `password`

