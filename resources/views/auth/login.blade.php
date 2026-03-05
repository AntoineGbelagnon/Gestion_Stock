@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-sign-in-alt"></i> Connexion</h4>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('login') }}" novalidate>
                        @csrf

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Adresse email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" required autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Mot de passe -->
                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                   id="password" name="password" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Bouton soumettre -->
                        <button type="submit" class="btn btn-primary w-100 mb-3">
                            <i class="fas fa-sign-in-alt"></i> Se connecter
                        </button>

                        <!-- Liens -->
                        <div class="text-center">
                            <p class="mb-2">
                                Si vous n'avez pas de compte, contactez un administrateur pour en créer un.
                            </p>
                            <a href="#">Mot de passe oublié?</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Informations d'authentification 3FA -->
            <div class="alert alert-info mt-4" role="alert">
                <h6 class="alert-heading"><i class="fas fa-lock"></i> Authentification sécurisée en 3 étapes</h6>
                <p class="mb-2">Après connexion, vous devrez vérifier votre identité via:</p>
                <ol class="mb-0">
                    <li><strong>Email:</strong> Vérification par code OTP</li>
                    <li><strong>Téléphone:</strong> Vérification par SMS</li>
                    <li><strong>Authentificateur:</strong> Vérification par app authenticator</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection
