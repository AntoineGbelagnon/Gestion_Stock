<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartStock Pro - Gestion de Stock Intelligente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .hero {
            min-height: 100vh;
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            display: flex;
            align-items: center;
            color: white;
        }
        .hero h1 {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 1.5rem;
        }
        .hero .lead {
            font-size: 1.3rem;
            margin-bottom: 2rem;
        }
        .feature-card {
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .badge-number {
            background-color: #2563eb;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 1rem;
            float: left;
        }
    </style>
</head>
<body>
    <!-- Navigation simple -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                <i class="fas fa-box-open"></i> SmartStock Pro
            </a>
            <div class="navbar-nav ms-auto">
                @if (auth()->check())
                    <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="nav-link btn btn-link">Déconnexion</button>
                    </form>
                @else
                    <a class="nav-link" href="{{ route('login') }}">Connexion</a>
                    <span class="nav-link">Inscription désactivée</span>
                @endif
            </div>
        </div>
    </nav>

    <!-- Section Héro -->
    <div class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1>
                        <i class="fas fa-box-open"></i> SmartStock Pro
                    </h1>
                    <p class="lead">
                        Gestion complète de votre stock avec authentification sécurisée en 3 étapes
                    </p>
                    
                    <div class="d-flex gap-3 mb-4">
                        @if (auth()->check())
                            <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg">
                                <i class="fas fa-chart-line"></i> Tableau de bord
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-light btn-lg">
                                <i class="fas fa-sign-in-alt"></i> Se connecter
                            </a>
                            <a href="#" class="btn btn-outline-light btn-lg" onclick="alert('Contactez l\'administrateur pour créer un compte')">
                                <i class="fas fa-user-plus"></i> S'inscrire
                            </a>
                        @endif
                    </div>

                    <!-- Points clés -->
                    <div class="mt-5">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-check-circle me-3" style="font-size: 1.5rem;"></i>
                            <span>Authentification sécurisée à 3 facteurs</span>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-check-circle me-3" style="font-size: 1.5rem;"></i>
                            <span>Gestion complète des produits et stock</span>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-check-circle me-3" style="font-size: 1.5rem;"></i>
                            <span>Suivi des ventes et des bénéfices</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle me-3" style="font-size: 1.5rem;"></i>
                            <span>Rapports et analyses détaillés</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="feature-card p-5">
                        <div class="text-center">
                            <i class="fas fa-lock" style="font-size: 4rem; color: #2563eb; margin-bottom: 1rem; display: block;"></i>
                            <h3 class="mb-3">Sécurité renforcée</h3>
                            <p class="text-muted mb-4">
                                SmartStock Pro utilise une authentification à trois facteurs pour protéger votre compte:
                            </p>
                            
                            <div class="text-start">
                                <div class="mb-3">
                                    <div class="badge-number">1</div>
                                    <strong>Vérification Email</strong>
                                    <p class="text-muted small">Confirmez votre identité via un code OTP</p>
                                </div>
                                <div class="mb-3 mt-3">
                                    <div class="badge-number">2</div>
                                    <strong>Vérification Téléphone</strong>
                                    <p class="text-muted small">Confirmez via SMS</p>
                                </div>
                                <div class="mb-3 mt-3">
                                    <div class="badge-number">3</div>
                                    <strong>Authentificateur App</strong>
                                    <p class="text-muted small">Code TOTP depuis Google Authenticator</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0">&copy; 2026 SmartStock Pro. Tous droits réservés.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

