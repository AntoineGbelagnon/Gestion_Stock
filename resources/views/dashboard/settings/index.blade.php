@extends('layouts.app')

@section('title', 'Paramètres')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2><i class="fas fa-cog"></i> Paramètres</h2>
    </div>
</div>

@if ($message = Session::get('success'))
    <div class="alert alert-success">
        {{ $message }}
    </div>
@endif
@if ($message = Session::get('error'))
    <div class="alert alert-danger">
        {{ $message }}
    </div>
@endif

<!-- Navigation onglets -->
<ul class="nav nav-tabs mb-4" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="account-tab" data-bs-toggle="tab" data-bs-target="#account" type="button" role="tab">
            <i class="fas fa-user"></i> Mon compte
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button" role="tab">
            <i class="fas fa-lock"></i> Sécurité
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="preferences-tab" data-bs-toggle="tab" data-bs-target="#preferences" type="button" role="tab">
            <i class="fas fa-sliders-h"></i> Préférences
        </button>
    </li>
</ul>

<!-- Contenu des onglets -->
<div class="tab-content">
    <!-- Mon compte -->
    <div class="tab-pane fade show active" id="account" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('dashboard.settings.update') }}">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="settingsName" class="form-label">Nom complet</label>
                            <input type="text" class="form-control" id="settingsName" name="name" value="{{ auth()->user()->name }}">
                        </div>
                        <div class="col-md-6">
                            <label for="settingsEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="settingsEmail" name="email" value="{{ auth()->user()->email }}">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="settingsPhone" class="form-label">Téléphone</label>
                            <input type="tel" class="form-control" id="settingsPhone" name="phone_number" value="{{ auth()->user()->phone_number }}">
                        </div>
                        <div class="col-md-6">
                            <label for="settingsRole" class="form-label">Rôle</label>
                            <input type="text" class="form-control" id="settingsRole" value="{{ auth()->user()->role?->name ?? '-' }}" disabled>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Sécurité -->
    <div class="tab-pane fade" id="security" role="tabpanel">
        <div class="card mb-3">
            <div class="card-header border-bottom">
                <h5 class="mb-0">Authentification à deux/trois facteurs</h5>
            </div>
            <div class="card-body">
                <p class="text-muted">Votre authentification 3FA est actuellement <strong class="text-success">ACTIVÉE</strong></p>
                <div class="alert alert-success" role="alert">
                    <h6><i class="fas fa-check-circle"></i> Statut de vérification:</h6>
                    <ul class="mb-0">
                        <li><strong>Email:</strong> <span class="text-success">✓ Vérifié</span></li>
                        <li><strong>Téléphone:</strong> <span class="text-success">✓ Vérifié</span></li>
                        <li><strong>Authenticateur:</strong> <span class="text-success">✓ Configuré</span></li>
                    </ul>
                </div>
                <button class="btn btn-warning">
                    <i class="fas fa-redo"></i> Reconfigurer l'authentification
                </button>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header border-bottom">
                <h5 class="mb-0">Changer le mot de passe</h5>
            </div>
            <div class="card-body">
                <form>
                    <div class="mb-3">
                        <label for="currentPassword" class="form-label">Mot de passe actuel</label>
                        <input type="password" class="form-control" id="currentPassword" required>
                    </div>
                    <div class="mb-3">
                        <label for="newPassword" class="form-label">Nouveau mot de passe</label>
                        <input type="password" class="form-control" id="newPassword" required>
                    </div>
                    <div class="mb-3">
                        <label for="confirmPassword" class="form-label">Confirmation</label>
                        <input type="password" class="form-control" id="confirmPassword" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Changer le mot de passe</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header border-bottom">
                <h5 class="mb-0">Sessions actives</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Appareil</th>
                            <th>Localisation</th>
                            <th>Dernière activité</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Windows Chrome</td>
                            <td>France</td>
                            <td>À l'instant</td>
                            <td>
                                <button class="btn btn-sm btn-outline-danger">Déconnecter</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Préférences -->
    <div class="tab-pane fade" id="preferences" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('dashboard.settings.update') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="language" class="form-label">Langue</label>
                        <select class="form-select" id="language" name="language">
                            <option value="fr" {{ (auth()->user()->preferences['language'] ?? '') === 'fr' ? 'selected' : '' }}>Français</option>
                            <option value="en" {{ (auth()->user()->preferences['language'] ?? '') === 'en' ? 'selected' : '' }}>English</option>
                            <option value="es" {{ (auth()->user()->preferences['language'] ?? '') === 'es' ? 'selected' : '' }}>Español</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="theme" class="form-label">Thème</label>
                        <select class="form-select" id="theme" name="theme">
                            <option value="light" {{ (auth()->user()->preferences['theme'] ?? '') === 'light' ? 'selected' : '' }}>Clair</option>
                            <option value="dark" {{ (auth()->user()->preferences['theme'] ?? '') === 'dark' ? 'selected' : '' }}>Sombre</option>
                            <option value="auto" {{ (auth()->user()->preferences['theme'] ?? '') === 'auto' ? 'selected' : '' }}>Auto</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notifications</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="emailNotif" name="email_notif" value="1" {{ (auth()->user()->preferences['email_notif'] ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="emailNotif">
                                Notifications par email
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="smsNotif" name="sms_notif" value="1" {{ (auth()->user()->preferences['sms_notif'] ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="smsNotif">
                                Notifications par SMS
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Enregistrer les préférences</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
