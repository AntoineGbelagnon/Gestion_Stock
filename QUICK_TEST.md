# Guide de Test du Système de Gestion des Produits

## Prérequis
- Le serveur Laravel doit être en cours d'exécution
- Une connexion PostgreSQL fonctionnelle
- Migrations exécutées au moins une fois

## Étapes pour préparer le test

### 1. Exécuter les migrations (si ce n'est pas déjà fait)
```bash
php artisan migrate
```

### 2. Peupler la base de données avec des données de test
```bash
php artisan db:seed --class=ProductSeeder
```

Cela va créer :
- **5 catégories** : Électronique, Vêtements, Alimentation, Maison, Loisirs
- **3 fournisseurs** : Fournisseur A, Fournisseur B, Fournisseur C
- **4 produits d'exemple** :
  - Souris sans fil (Électronique - 50 unités)
  - Clavier mécanique (Électronique - 25 unités)
  - T-shirt coton (Vêtements - 100 unités)
  - Café moulu (Alimentation - 200 kg)

### 3. Démarrer le serveur de développement
```bash
php artisan serve
```

De par défaut, l'application sera accessible à `http://localhost:8000`

## Tester le système

### Accent 1: Se connecter au système

1. Accédez à `http://localhost:8000/login`
2. Authentifiez-vous avec un compte administrateur ou gestionnaire
3. Vous verrez le tableau de bord avec le menu latéral

### Accent 2: Afficher les produits existants

1. Cliquez sur **"Produits"** dans le menu latéral
2. Vous verrez la liste de tous les produits avec :
   - Référence et nom du produit
   - Catégorie (badge coloré)
   - Stock actuel et stock minimum
   - Prix d'achat et de vente
   - Marge bénéficiaire (%)
   - Les 4 produits de test devraient apparaître

### Accent 3: Filtrer et rechercher les produits

1. Sur la page des produits, utilisez :
   - **Barre de recherche** : Rechercher par nom ou référence
   - **Filtre par catégorie** : Afficher uniquement les produits d'une catégorie
   - **Filtre par statut** : Afficher uniquement les produits actifs/inactifs
2. Testez de différentes combinaisons pour vérifier que les filtres fonctionnent

### Accent 4: Ajouter un nouveau produit

1. Cliquez sur le bouton **"Ajouter un produit"** (vert)
2. Remplissez le formulaire avec :
   - **Nom** : Utilisez un nom unique (ex: "Écran 24 pouces")
   - **Référence** : Utilisez une référence unique (ex: "ECRAN-001")
   - **Catégorie** : Sélectionnez une catégorie existante
   - **Fournisseur** : Sélectionnez un fournisseur
   - **Prix d'achat** : Prix payé au fournisseur
   - **Prix de vente** : Prix facturé au client
   - **Quantité en stock** : Quantité initiale
   - **Stock minimum** : Alerte si stock < ce chiffre
   - **Unité** : pcs, kg, litre, etc.
   - **Image** : Upload optionnel
   - **Actif** : Cochez pour que le produit soit visible
3. Cliquez sur **"Enregistrer"**
4. Vous serez redirigé vers la fiche du produit nouvellement créé
5. **Vérification** : Retournez à la liste des produits pour confirmer que votre produit y apparaît

### Accent 5: Consultation d'un produit

1. Cliquez sur le bouton **"Voir"** (icône œil) ou sur le nom d'un produit
2. Vous verrez :
   - Toutes les informations du produit
   - L'image du produit (ou placeholder)
   - L'historique des mouvements de stock (derniers 20)
   - Les timestamps (créé le, modifié le)
   - Un bouton **"Modifier"** (si vous êtes gestionnaire)

### Accent 6: Modifier un produit

1. Sur la page de détail du produit, cliquez sur **"Modifier"**
2. Changez les informations (sauf la quantité en stock)
3. Cliquez sur **"Enregistrer"**
4. Confirmez que les changements sont appliqués en retournant à la page de détail

### Accent 7: Ajuster le stock d'un produit

1. Sur la page de détail du produit, s'il existe un formulaire d'ajustement de stock :
   - Sélectionnez le **type** : Entrée/Sortie/Ajustement
   - Entrez la **quantité**
   - Ajoutez une **raison** (optionnel) : ex. "Vérification d'inventaire", "Retour client"
   - Cliquez sur **"Ajuster le stock"**
2. Le stock devrait être mis à jour et une entrée ajoutée à l'historique

### Accent 8: Historique des mouvements de stock

1. Sur chaque page de produit, consultez l'historique des mouvements :
   - Type de mouvement (Entrée/Sortie/Ajustement)
   - Quantité modifiée
   - Stock avant et après
   - Raison (si fournie)
   - Date et heure
   - Utilisateur qui a effectué l'action

### Accent 9: Vérifier la persistance des données

1. Créez plusieurs produits et ajustez leurs stocks
2. Fermez et réouvrez le navigateur
3. Reconnectez-vous et allez à la page des produits
4. **Vérification** : Tous les produits créés et modifications devraient être présents

## Cas de test recommandés

### Test 1 : Création complète
- [ ] Créer un produit avec tous les champs remplis
- [ ] Upload une image
- [ ] Vérifier qu'il apparaît dans la liste et les recherches

### Test 2 : Stock et prix
- [ ] Créer un produit avec prix 10,50 € (achat) et 19,99 € (vente)
- [ ] Vérifier que la marge s'affiche correctement (≈90%)
- [ ] Créer plusieurs ajustements de stock
- [ ] Vérifier que l'historique enregistre tout

### Test 3 : Validation des formulaires
- [ ] Tentez de créer un produit sans "Nom" → Erreur attendue
- [ ] Tentez de créer avec une référence dupliquée → Erreur attendue
- [ ] Tentez des prix négatifs → Erreur attendue
- [ ] Tentez une quantité de stock décimale → Erreur attendue

### Test 4 : Filtres et recherche
- [ ] Recherchez par référence (ex: "SOURIS")
- [ ] Filtrez par catégorie "Électronique"
- [ ] Affichez uniquement les produits avec stock faible (< minimum)
- [ ] Combinez filtres et recherche

## Dépannage

### L'application ne démarre pas ?
```bash
# Vérifiez les fichiers de log
tail -f storage/logs/laravel.log

# Réinstallez les dépendances
composer install
npm install && npm run build
```

### Les migrations n'ont pas fonctionné ?
```bash
# Rollback et réexécution
php artisan migrate:refresh
php artisan migrate

# Puis seeder
php artisan db:seed --class=ProductSeeder
```

### Les images n'apparaissent pas ?
```bash
# Créez le lien symbolique
php artisan storage:link
```

### Les styles/CSS ne chargent pas ?
```bash
# Recompilez les assets
npm run build
# ou en mode watch
npm run dev
```

## Données attendues après seeding

| Produit | Référence | Catégorie | Stock | Prix Achat | Prix Vente | Marge |
|---------|-----------|-----------|-------|-----------|-----------|-------|
| Souris sans fil | SOURIS-001 | Électronique | 50 | €8,50 | €15,99 | ~88% |
| Clavier mécanique | CLAVIER-001 | Électronique | 25 | €45,00 | €79,99 | ~78% |
| T-shirt coton | TSHIRT-001 | Vêtements | 100 | €5,00 | €12,99 | ~160% |
| Café moulu | CAFE-001 | Alimentation | 200 kg | €3,50 | €7,99 | ~128% |

## Notes importantes

1. **Permissions** : Les gestionnaires (managers) voient tous les produits et peuvent les modifier.
   Les caissiers (cashiers) voient les produits mais ne peuvent pas les modifier.
   
2. **Soft deletes** : Les produits supprimés restent dans la base mais sont marqués comme supprimés.

3. **Images** : Les images sont stockées dans `storage/app/public/products/`.
   Assurez-vous que `php artisan storage:link` a été exécuté.

4. **StockMovements** : Chaque création/modification de produit crée une entrée dans la table `stock_movements`
   pour suivre l'historique.

## Prochaines étapes

Une fois satisfait de la gestion des produits, vous pouvez :
1. Implémenter l'interface des **Ventes** (pour les caissiers)
2. Implémenter l'interface des **Achats/Approvisionnements** (pour les gestionnaires)
3. Configurer les **Rapports et Analyses** d'inventaire
