# Règles du Projet PARADOU POS (MSK DRY PLUS)

## Maintenance Obligatoire de la Documentation

À chaque ajout, modification ou suppression d'une fonctionnalité (feature, règle métier, table/migration, route, écran ou flux utilisateur) dans ce dépôt :

1. **Mettre à jour `documentation/CAHIER_DES_CHARGES_ET_ARCHITECTURE.md` :**
   - Ajouter ou mettre à jour la fonctionnalité dans la section **5. Spécifications Fonctionnelles Détaillées**.
   - Mettre à jour les sections **4. Schéma de Base de Données** et **6. Cartographie des Routes & API** si de nouvelles tables, colonnes ou routes ont été introduites.
   - Ajouter une entrée datée dans la section **8. Journal des Évolutions (Changelog Documentation)**.

2. **Mettre à jour `documentation/MANUEL_UTILISATION.md` :**
   - Ajouter ou mettre à jour la procédure pas-à-pas expliquant comment utiliser la fonctionnalité côté Caissier et/ou Administrateur.

3. **Vérification :**
   - Exécuter les tests PHPUnit pertinents (`php artisan test`) et ne documenter que les comportements réellement implémentés et vérifiés dans le code.
