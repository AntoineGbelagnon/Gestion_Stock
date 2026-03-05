# 🚀 Quick Start - SmartStock Pro

Démarrez rapidement avec SmartStock Pro en quelques étapes simples!

## ⚡ Installation Rapide (5 minutes)

### Étape 1: Préparation de l'environnement
```bash
# Depuis la racine du projet
cd D:\KPRIMESOFT\GestionStock\GestionStock

# Installer les dépendances PHP
composer install

# Installer les dépendances npm (optionnel pour le frontend)
npm install
```

### Étape 2: Configuration
```bash
# Copier le fichier .env
cp .env.example .env

# Générer la clé d'application
php artisan key:generate
```

### Étape 3: Base de données
```bash
# Éditer le fichier .env
# Assurez-vous que DB_NAME, DB_USERNAME, DB_PASSWORD sont correctes

# Exécuter les migrations
php artisan migrate

# Initialiser les rôles et permissions
php artisan db:seed
```

### Étape 4: Démarrer l'application
```bash
# Terminal 1: Lanc le serveur Laravel
php artisan serve

# Terminal 2 (optionnel): Compiler les assets
npm run dev
```

✅ L'application est maintenant disponible sur `http://localhost:8000`

---

## 👤 Créer un Compte

1. Allez sur la page d'accueil
2. Cliquez sur **"S'inscrire"**
3. Remplissez le formulaire:
   - **Nom**: John Doe
   - **Email**: john@example.com
   - **Mot de passe**: Password@123
   - **Téléphone**: +33612345678
4. Acceptez les conditions
5. Cliquez sur **"S'inscrire"**

### 📧 Vérification Email
1. Consultez les logs Laravel (terminal)
2. Cherchez le code OTP à 6 chiffres
3. Saisissez le code dans le formulaire
4. Cliquez sur **"Vérifier"**

### 📱 Vérification Téléphone
1. Le code OTP est affiché dans les logs
2. Saisissez le code dans le formulaire
3. Cliquez sur **"Vérifier"**

### 🔐 Configuration Authenticateur
1. Installez **Google Authenticator** ou **Microsoft Authenticator**
2. Cliquez sur **"Générer le QR Code"**
3. Scannez le QR code avec votre app d'authentification
4. Saisissez le code à 6 chiffres généré
5. Cliquez sur **"Vérifier et terminer"**
6. **Sauvegardez les codes de sauvegarde** en lieu sûr!

✅ Vous êtes maintenant connecté et sur le tableau de bord!

---

## 🔒 Connexion Existante

1. Allez sur `/login`
2. Saisissez votre email et mot de passe
3. Répétez les 3 étapes de vérification (email, SMS, authenticateur)

---

## 🎯 Fonctionnalités Principales

### Dashboard Principal (`/dashboard`)
- Statistiques clés (produits, stock, ventes, bénéfices)
- Graphiques des performances
- Accès rapide aux différents modules

### Gestion Produits
- **Créer** un nouveau produit
- **Voir** tous les produits avec filtres
- **Modifier** les prix et stock
- **Supprimer** un produit

### Gestion Fournisseurs
- Ajouter des fournisseurs
- Enregistrer les contacts
- Historique des approvisionnements

### Approvisionnement
- Créer des commandes
- Suivre l'état des commandes
- Mettre à jour le stock automatiquement

### Ventes
- Interface de caisse intuitive
- Ajouter des articles à la vente
- Calcul automatique du total TTC
- Enregistrement du paiement (espèces, carte, chèque)

### Factures
- Génération automatique
- Impression et téléchargement PDF
- Historique complet

### Rapports
- Ventes par jour/mois/année
- Analyse des profits
- Produits les plus vendus
- Export Excel/PDF

---

## 👥 Gestion des Rôles

### 3 Rôles disponibles:

#### 👨‍💼 Administrateur (Admin)
- Accès complet à toutes les fonctionnalités
- Gestion des utilisateurs
- Modification des paramètres système

#### 📊 Gestionnaire (Manager)
- Gestion des produits et catégories
- Gestion des fournisseurs
- Suivi des approvisionnements
- Génération de rapports

#### 🛒 Caissier (Cashier)
- Accès aux ventes uniquement
- Génération des factures
- Consultation des rapports basiques

---

## ⚙️ Paramètres Utilisateur

### Mon Compte
- Modifier le nom, email, téléphone
- Afficher le rôle

### Sécurité
- Voir le statut 3FA
- Changer le mot de passe
- Voir les sessions actives

### Préférences
- Changer la langue (FR/EN/ES)
- Choisir le thème (Clair/Sombre/Auto)
- Configurer les notifications

---

## 📞 Codes OTP de Test

Comme nous ne configurons pas vraiment Twilio/Gmail pour la démo:

### Email OTP
- Consultez le terminal Laravel
- Cherchez: `Email OTP pour...`

### SMS OTP
- Consultez le terminal Laravel
- Cherchez: `SMS OTP pour...`

### TOTP (Authenticateur)
- Généré en temps réel par le secret Base32
- Utilisez n'importe quel app d'authentification

---

## 🔧 Dépannage Courant

### Erreur: "SQLSTATE[HY000]: Can't connect to MySQL"
```bash
# Vérifiez que MySQL est lancé
# Vérifiez les credentials dans .env
# Créez la base de données:
mysql -u root -p
CREATE DATABASE gestion_stock;
```

### Erreur: "Class not found"
```bash
# Régénérez l'autoloader
composer dump-autoload

# Ou nettoyez le cache
php artisan cache:clear
```

### Erreur: "CSRF token mismatch"
```bash
# Nettoyez le cookie cache
php artisan cache:clear
php artisan view:clear
```

---

## 📚 Fichiers Importants

```
.env                    ← Configuration de l'application
routes/web.php          ← Routes (endpoints)
app/Http/Controllers/   ← Contrôleurs (logique)
app/Models/             ← Modèles (base de données)
resources/views/        ← Vues (templates Blade)
database/migrations/    ← Schéma base de données
```

---

## 🎓 Commandes Utiles

```bash
# Voir toutes les routes
php artisan route:list

# Accéder à la console PHP interactive
php artisan tinker

# Créer un modèle + migration
php artisan make:model Product -m

# Créer un contrôleur
php artisan make:controller ProductController

# Créer une migration spécifique
php artisan make:migration create_products_table

# Voir les migrations exécutées
php artisan migrate:status

# Rollback des migrations
php artisan migrate:reset

# Réexécuter les migrations
php artisan migrate:fresh --seed
```

---

## 🌐 Endpoints Principaux

| Service | URL | Méthode |
|---------|-----|---------|
| Accueil | `/` | GET |
| Inscription | **désactivée** | désormais gérée uniquement par l'administrateur depuis le tableau de bord |
| Connexion | `/login` | GET/POST |
| Vérif Email | `/verify/email` | GET/POST |
| Vérif Téléphone | `/verify/phone` | GET/POST |
| Vérif Authenticateur | `/verify/otp` | GET/POST |
| Dashboard | `/dashboard` | GET |
| Produits | `/dashboard/products` | GET |
| Fournisseurs | `/dashboard/suppliers` | GET |
| Achats | `/dashboard/purchases` | GET |
| Ventes | `/dashboard/sales` | GET |
| Factures | `/dashboard/invoices` | GET |
| Rapports | `/dashboard/reports` | GET |
| Utilisateurs | `/dashboard/users` | GET |
| Paramètres | `/dashboard/settings` | GET |
| Déconnexion | `/logout` | POST |

---

## 💡 Tips & Tricks

1. **Bouton de menu**: Utilisez le hamburger pour naviguer sur mobile
2. **Recherche**: Tous les tableaux supportent la recherche
3. **Filtrages**: Utilisez les dropdowns pour filtrer par catégorie/statut
4. **Export**: Boutons d'export disponibles dans les rapports
5. **Deux facteurs**: Gardez vos codes de secours en sécurité!

---

## 🎉 Prêt à commencer?

```bash
# 1. Terminal 1
php artisan serve

# 2. Browser
http://localhost:8000

# 3. S'inscrire et suivre le flux 3FA

# 4. Découvrir SmartStock Pro!
```

**Bienvenue sur SmartStock Pro! 🚀**

Pour plus de détails, consultez `SETUP_GUIDE.md` et `COMPLETION_REPORT.md`.
