# SmartStock Pro - Application de Gestion de Stock

Une application web de gestion de stock intelligente avec authentification sécurisée en 3 étapes, développée avec Laravel et Blade.

## 🔐 Authentification à 3 Facteurs

SmartStock Pro utilise une authentification sécurisée en trois étapes :

1. **Vérification Email** - Code OTP envoyé par email (valide 10 minutes)
2. **Vérification Téléphone** - Code OTP envoyé par SMS
3. **Authentificateur App** - Code TOTP depuis Google Authenticator, Microsoft Authenticator, ou Authy

## 🚀 Installation

### Prérequis
- PHP 8.1+
- MySQL 8.0+
- Composer
- Node.js 14+

### Étapes d'installation

1. **Cloner le repository**
```bash
git clone <repository-url>
cd GestionStock
```

2. **Installer les dépendances**
```bash
composer install
npm install
```

3. **Configuration de l'environnement**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configurer la base de données**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_stock
DB_USERNAME=root
DB_PASSWORD=
```

5. **Exécuter les migrations**
```bash
php artisan migrate
```

6. **Initialiser les rôles et permissions**
```bash
php artisan db:seed
```

7. **Démarrer le serveur**
```bash
php artisan serve
```

L'application sera disponible sur `http://localhost:8000`

## 📋 Fonctionnalités Principales

### Gestion des Utilisateurs
- Inscription et connexion sécurisée
- Authentification 3FA obligatoire
- Gestion des rôles: Administrateur, Gestionnaire, Caissier
- Permissions granulaires par rôle

### Gestion des Produits
- Création, modification, suppression de produits
- Gestion des catégories
- Suivi du prix d'achat et de vente
- Alertes de stock faible

### Gestion des Fournisseurs
- Enregistrement des fournisseurs
- Historique des approvisionnements
- Contact et coordonnées

### Approvisionnement
- Enregistrement des achats
- Mise à jour automatique du stock
- Calcul du coût total

### Gestion des Ventes
- Interface de caisse
- Déduction automatique du stock
- Calcul automatique du bénéfice
- Plusieurs modes de paiement

### Facturation
- Génération automatique des factures
- Numérotation automatique
- Téléchargement en PDF

### Tableau de Bord
- Statistiques en temps réel
- Graphiques des ventes
- Analyse des profits
- Produits les plus vendus

### Rapports et Statistiques
- Ventes quotidiennes, mensuelles et annuelles
- Analyse des profits
- Export en Excel et PDF

## 👥 Rôles et Permissions

### Administrateur
- Accès complet à toutes les fonctionnalités
- Gestion des utilisateurs
- Modification des paramètres

### Gestionnaire
- Gestion des produits et catégories
- Gestion des fournisseurs
- Suivi des approvisionnements
- Génération de rapports

### Caissier
- Accès aux ventes uniquement
- Génération des factures
- Consultation des rapports basiques

## 🔧 Configuration Firebase (Optionnel)

Pour utiliser l'authentification par SMS réelle, configurez les services SMS:

```env
SMS_DRIVER=twilio
TWILIO_ACCOUNT_SID=your_account_sid
TWILIO_AUTH_TOKEN=your_auth_token
TWILIO_PHONE_NUMBER=+1234567890
```

## 🗄️ Structure de la Base de Données

### Tables Principales
- `users` - Utilisateurs
- `roles` - Rôles utilisateur
- `permissions` - Permissions
- `role_permissions` - Pivot table rôles-permissions
- `two_factor_authentications` - Configuration 2FA/3FA

### Tables Futures (à implémenter)
- `products` - Produits
- `categories` - Catégories
- `suppliers` - Fournisseurs
- `purchases` - Achats/Approvisionnements
- `sales` - Ventes
- `invoices` - Factures
- `invoice_items` - Détail des factures

## 📱 Routes Principales

### Authentification
- `GET /login` - Formulaire de connexion
- `POST /login` - Traitement connexion
- **La création de comptes n'est plus publique.** Seul l'administrateur peut créer des utilisateurs depuis le tableau de bord.- `GET /verify/email` - Vérification email
- `GET /verify/phone` - Vérification téléphone
- `GET /verify/otp` - Vérification authenticateur

### Dashboard
- `GET /dashboard` - Tableau de bord principal
- `GET /dashboard/products` - Gestion produits
- `GET /dashboard/suppliers` - Gestion fournisseurs
- `GET /dashboard/purchases` - Approvisionnement
- `GET /dashboard/sales` - Ventes
- `GET /dashboard/invoices` - Factures
- `GET /dashboard/reports` - Rapports
- `GET /dashboard/users` - Utilisateurs (Admin)
- `GET /dashboard/settings` - Paramètres

## 🧪 Compte de Test

Après le seeding, vous pouvez créer un utilisateur test via l'enregistrement.

Pour créer un utilisateur administrateur directement:
```bash
php artisan tinker
>>> use App\Models\User;
>>> use App\Models\Role;
>>> $admin = Role::where('slug', 'admin')->first();
>>> User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => bcrypt('password'), 'role_id' => $admin->id, 'phone_number' => '+33612345678', 'two_factor_enabled' => true])
```

## 📝 Technologies Utilisées

- **Backend**: Laravel 10+
- **Frontend**: Blade, Bootstrap 5, jQuery
- **Base de données**: MySQL
- **Graphiques**: Chart.js
- **Authentification**: Laravel Sanctum
- **Validation**: Form Request + Validation Laravel

## 🔒 Sécurité

- Authentification 3FA obligatoire
- Protection CSRF
- Validation des entrées
- Hash des mots de passe
- Codes OTP avec expiration
- Sauvegarde des codes de secours

## 📧 Configuration Email

Configurez le service SMTP pour les emails OTP:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@smartstock.com
MAIL_FROM_NAME="SmartStock Pro"
```

## 🐛 Dépannage

### Erreur de migration
```bash
php artisan migrate:reset
php artisan migrate
```

### Cache à vider
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## 📦 Prochaines Étapes

1. Implémenter les modèles et migrations pour les produits
2. Créer l'API REST pour les stocks
3. Intégrer la génération PDF (DomPDF)
4. Ajouter l'export Excel (Laravel Excel)
5. Implémenter le graphique d'analyse des stocks
6. Tests unitaires et d'intégration

## 📄 Licence

Ce projet est sous licence MIT.

## 👨‍💼 Support

Pour toute question ou assistance, veuillez créer une issue ou contacter l'équipe de développement.

---

**Développé avec ❤️ pour SmartStock Pro**
