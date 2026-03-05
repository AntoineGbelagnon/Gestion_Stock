# 📚 Documentation Technique - SmartStock Pro

## 🏗️ Architecture Générale

```
Frontend (Blade Templates)
        ↓
Routes (web.php)
        ↓
Controllers (Http/Controllers/)
        ↓
Models (Eloquent ORM)
        ↓
Database (MySQL)
```

---

## 🔐 Flux d'Authentification 3FA

### 1. Enregistrement
```
User fills form
    ↓
RegisterController::register()
    ├─ Validate input
    ├─ Hash password
    ├─ Create User with role_id=cashier
    ├─ Create TwoFactorAuthentication record
    └─ Redirect to email verification
```

### 2. Connexion
```
User login form
    ↓
LoginController::login()
    ├─ Validate credentials
    └─ if (two_factor_enabled)
        └─ Redirect to /verify/email
```

### 3. Vérification Email
```
VerifyEmailController::sendOtp()
    ├─ Generate 6-digit OTP
    ├─ Save to two_factor_authentications.otp_code
    ├─ Set expiration (10 minutes)
    └─ Send via Mail

VerifyEmailController::verify()
    ├─ Validate OTP
    ├─ Check expiration
    ├─ Check attempts limit (3)
    ├─ Update email_verified_at
    └─ Redirect to /verify/phone
```

### 4. Vérification Téléphone
```
VerifyPhoneController::sendSms()
    ├─ Generate 6-digit OTP
    ├─ Save to database
    └─ Send via SMS (log for demo)

VerifyPhoneController::verify()
    ├─ Validate OTP (same flow as email)
    ├─ Update phone_verified_at
    └─ Redirect to /verify/otp
```

### 5. Vérification Authenticateur
```
VerifyOtpController::generateSecret()
    ├─ Generate Base32 secret (32 chars)
    ├─ Generate QR code SVG
    └─ Return JSON response

VerifyOtpController::verify()
    ├─ Validate TOTP code
    ├─ Save secret to database
    ├─ Generate backup codes (10)
    ├─ Auth::login()
    └─ Redirect to /dashboard
```

---

## 📊 Modèles de Données

### User
```php
class User extends Authenticatable {
    - id: bigint
    - name: string
    - email: string unique
    - password: string hashed
    - phone_number: string
    - role_id: foreign (nullable)
    - two_factor_enabled: boolean
    - email_verified_at: timestamp (nullable)
    - remember_token: string
    - created_at, updated_at
    
    Relations:
    - role() BelongsTo Role
    - twoFactorAuthentication() HasOne TwoFactorAuthentication
}
```

### Role
```php
class Role extends Model {
    - id: bigint
    - name: string unique
    - slug: string unique
    - description: string (nullable)
    - created_at, updated_at
    
    Relations:
    - users() HasMany User
    - permissions() BelongsToMany Permission
}
```

### Permission
```php
class Permission extends Model {
    - id: bigint
    - name: string unique
    - slug: string unique
    - description: string (nullable)
    - created_at, updated_at
    
    Relations:
    - roles() BelongsToMany Role
}
```

### TwoFactorAuthentication
```php
class TwoFactorAuthentication extends Model {
    - id: bigint
    - user_id: foreign (unique)
    - otp_code: string (nullable)
    - email_verified_at: timestamp (nullable)
    - phone_verified_at: timestamp (nullable)
    - phone_number: string (nullable)
    - authenticator_app_secret: string (nullable)
    - backup_codes: json array
    - otp_expires_at: timestamp (nullable)
    - attempts: integer default 0
    - is_enabled: boolean default false
    - created_at, updated_at
    
    Relations:
    - user() BelongsTo User
}
```

### Pivot: RolePermission
```
role_id  | permission_id | timestamps
---------|---------------|------------
1        | 1             | timestamps
1        | 2             | timestamps
...
```

---

## 🛣️ Routes Détaillées

### Routes d'Authentification

#### Registration
```
(Les routes d'inscription publique ont été supprimées ;
les nouveaux utilisateurs sont créés par l'administrateur via le tableau de bord.)
```

#### Login
```
GET  /login              → LoginController@showLoginForm
POST /login              → LoginController@login
POST /logout             → LoginController@logout
```

#### Email Verification
```
GET  /verify/email       → VerifyEmailController@show
POST /verify/email/send  → VerifyEmailController@sendOtp
POST /verify/email       → VerifyEmailController@verify
```

#### Phone Verification
```
GET  /verify/phone       → VerifyPhoneController@show
POST /verify/phone/send  → VerifyPhoneController@sendSms
POST /verify/phone       → VerifyPhoneController@verify
```

#### Authenticator Setup
```
GET  /verify/otp         → VerifyOtpController@show
POST /verify/otp/generate → VerifyOtpController@generateSecret
POST /verify/otp         → VerifyOtpController@verify
```

### Routes Dashboard (Protégées)
```
GET /dashboard           → DashboardController@index
GET /dashboard/products  → DashboardController@products
GET /dashboard/suppliers → DashboardController@suppliers
GET /dashboard/purchases → DashboardController@purchases
GET /dashboard/sales     → DashboardController@sales
GET /dashboard/invoices  → DashboardController@invoices
GET /dashboard/reports   → DashboardController@reports
GET /dashboard/users     → DashboardController@users
GET /dashboard/settings  → DashboardController@settings
```

---

## 🔍 Contrôleurs

### RegisterController
```php
showRegistrationForm()      // Affiche le formulaire
register(Request $request)  // Traite l'enregistrement
```

### LoginController
```php
showLoginForm()           // Affiche le formulaire de connexion
login(Request $request)   // Traite la connexion
logout(Request $request)  // Déconnecte l'utilisateur
```

### VerifyEmailController
```php
show()                          // Affiche le formulaire de vérif email
sendOtp(Request $request)       // Envoie le code OTP par email
verify(Request $request)        // Valide le code OTP
```

### VerifyPhoneController
```php
show()                          // Affiche le formulaire de vérif téléphone
sendSms(Request $request)       // Envoie le code OTP par SMS
verify(Request $request)        // Valide le code OTP
```

### VerifyOtpController
```php
show()                          // Affiche la page d'authentificateur
generateSecret()                // Génère le secret TOTP
verify(Request $request)        // Valide le code TOTP

Private methods:
generateBase32Secret()          // Génère un secret Base32 aléatoire
base32Decode($encoded)          // Décode Base32
verifyTOTP($secret, $code)      // Valide le code TOTP
generateTOTPCode($secret, $time)// Génère un code TOTP
generateQRCode($email, $secret) // Génère un QR code SVG
generateBackupCodes()           // Génère 10 codes de sauvegarde
```

### DashboardController
```php
index()         // Dashboard principal avec statistiques
products()      // Onglet Produits
suppliers()     // Onglet Fournisseurs
purchases()     // Onglet Approvisionnement
sales()         // Onglet Ventes
invoices()      // Onglet Factures
reports()       // Onglet Rapports
users()         // Onglet Utilisateurs
settings()      // Onglet Paramètres
```

---

## 🎨 Vues Blade

### Hiérarchie des Vues

```
layouts/
├── app.blade.php          (Layout principal)
├── navbar.blade.php       (Barre de navigation)
└── sidebar.blade.php      (Barre latérale)

auth/
├── register.blade.php     (Inscription)
├── login.blade.php        (Connexion)
├── verify-email.blade.php (Vérif email)
├── verify-phone.blade.php (Vérif téléphone)
└── verify-otp.blade.php   (Vérif authenticateur)

dashboard/
├── index.blade.php        (Dashboard principal)
├── products/
│   └── index.blade.php
├── suppliers/
│   └── index.blade.php
├── purchases/
│   └── index.blade.php
├── sales/
│   └── index.blade.php
├── invoices/
│   └── index.blade.php
├── reports/
│   └── index.blade.php
├── users/
│   └── index.blade.php
└── settings/
    └── index.blade.php

welcome.blade.php          (Page d'accueil)
```

### Template Directives Blade

```blade
@extends('layouts.app')                    // Hériter d'un layout
@section('title', 'Mon titre')            // Définir une section
@yield('content')                          // Afficher une section
@if (condition) ... @endif                // Condition
@foreach ($items as $item) @endforeach    // Boucle
@auth ... @endauth                        // Si authentifié
@guest ... @endguest                      // Si non authentifié
{{ $variable }}                           // Echo contrôlé
{!! $html !!}                             // Echo HTML brut
@csrf                                     // Token CSRF
```

---

## 📄 Validations

### Règles de Validation

#### Registration
```php
'name'          => 'required|string|max:255'
'email'         => 'required|string|email|max:255|unique:users'
'password'      => 'required|confirmed|min:8|regex:/[A-Z]/|regex:/[a-z]/|regex:/[0-9]/'
'phone_number'  => 'required|string|regex:/^\+?[1-9]\d{1,14}$/'
```

#### Login
```php
'email'    => 'required|string|email'
'password' => 'required|string'
```

#### OTP Verification
```php
'otp'  => 'required|digits:6'
```

---

## 🗄️ Migration & Seeds

### Rôles Créés
```
1. Administrateur (admin) - Accès complet
2. Gestionnaire (manager) - Gestion + Rapports
3. Caissier (cashier) - Ventes + Factures
```

### Permissions (32 total)
```
Products:  view, create, edit, delete
Suppliers: view, create, edit, delete
Purchases: view, create, edit, delete
Sales:     view, create, edit, delete
Invoices:  view, create, edit, delete
Reports:   view, export
Users:     view, create, edit, delete
Settings:  view, edit
```

---

## 🔒 Sécurité

### Protections Implémentées

1. **CSRF Protection**: @csrf dans tous les formulaires
2. **Password Hashing**: bcrypt via Laravel
3. **OTP Expiration**: 10 minutes pour email/SMS
4. **Attempt Limiting**: Max 3 tentatives d'OTP
5. **Session Management**: invalidate + regenerate après logout
6. **Middleware Auth**: Protection des routes du dashboard

### À Ajouter en Production
- Rate limiting sur les tentatives d'OTP
- Captcha sur les formulaires
- Logging des tentatives de connexion
- IP whitelisting
- 2FA obligatoire pour les admins

---

## 📧 Email Configuration

### Variables d'Environnement
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=587
MAIL_USERNAME=xxxx
MAIL_PASSWORD=xxxx
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@smartstock.com
MAIL_FROM_NAME="SmartStock Pro"
```

### Envoi d'Email
```php
Mail::raw("Votre code est: $otp", function ($message) use ($user) {
    $message->to($user->email)
            ->subject('Code de vérification');
});
```

---

## 📱 Frontend Libraries

- **Bootstrap 5**: Framework CSS responsive
- **Font Awesome 6.4**: Icons
- **Chart.js 3.9**: Graphiques
- **jQuery 3.6**: Manipulation DOM (optionnel avec Vanilla JS)

---

## 🧪 Testing (À Implémenter)

```bash
# Exécuter les tests
php artisan test

# Tests avec coverage
php artisan test --coverage
```

### Test Example
```php
public function test_user_can_register()
{
    $response = $this->post('/register', [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'password' => 'Password@123',
        'password_confirmation' => 'Password@123',
        'phone_number' => '+33612345678',
    ]);
    
    $this->assertDatabaseHas('users', [
        'email' => 'john@example.com',
    ]);
}
```

---

## 🚀 Déploiement

### Checklist Pré-Production
- [ ] Définir `APP_ENV=production` dans .env
- [ ] Activer `APP_DEBUG=false`
- [ ] Générer une clé d'application unique
- [ ] Configurer une vraie base de données
- [ ] Configurer le service email
- [ ] Configurer le service SMS
- [ ] Mettre en place HTTPS/SSL
- [ ] Configurer les logs
- [ ] Sauvegardes automatiques de BD

---

## 📞 Support & Maintenance

### Logs
```
storage/logs/laravel.log
```

### Cache & Config
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan storage:link
```

### Database
```bash
php artisan migrate:fresh --seed  # Reset complet
php artisan tinker                 # Console interactive
```

---

Cette documentation couvre l'architecture complète de SmartStock Pro!
