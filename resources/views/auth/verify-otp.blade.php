@extends('layouts.app')

@section('title', 'Vérification Authentificateur')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0"><i class="fas fa-qrcode"></i> Étape 3: Authentificateur</h4>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-warning" role="alert">
                        <i class="fas fa-info-circle"></i> Configurez votre authenticateur pour terminer
                    </div>

                    <!-- Étape de génération du secret -->
                    <div id="generate-step">
                        <p class="text-muted mb-3">
                            Installez une application d'authentification (Google Authenticator, Microsoft Authenticator, Authy, etc.)
                            puis scannez le code QR:
                        </p>
                        <button type="button" class="btn btn-warning w-100" id="generate-btn">
                            <i class="fas fa-key"></i> Générer le QR Code
                        </button>
                    </div>

                    <!-- Étape d'affichage du QR code -->
                    <div id="qr-step" style="display: none;">
                        <div class="text-center mb-3">
                            <div id="qr-code" style="display: none;">
                                <img id="qr-image" src="" alt="QR Code" class="img-fluid mb-3" style="max-width: 250px;">
                            </div>
                            <div id="secret-display" style="display: none;">
                                <p class="text-muted mb-2">Ou entrez manuellement ce secret:</p>
                                <code id="secret-code" style="font-size: 14px; word-break: break-all;"></code>
                            </div>
                        </div>
                        <button type="button" class="btn btn-link w-100" onclick="document.getElementById('qr-code').style.display = (document.getElementById('qr-code').style.display === 'none' ? 'block' : 'none'); document.getElementById('secret-display').style.display = (document.getElementById('secret-display').style.display === 'none' ? 'block' : 'none');">
                            Afficher le secret secret manuel
                        </button>
                    </div>

                    <!-- Étape de vérification -->
                    <div id="verify-step" style="display: none;" class="mt-3">
                        <form method="POST" action="{{ route('verification.otp') }}" novalidate>
                            @csrf
                            <div class="mb-3">
                                <label for="code" class="form-label">Code de vérification (6 chiffres)</label>
                                <input type="text" class="form-control form-control-lg text-center @error('code') is-invalid @enderror" 
                                       id="code" name="code" placeholder="000000" 
                                       maxlength="6" inputmode="numeric" required autofocus>
                                @error('code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-warning w-100 mb-2">
                                <i class="fas fa-check"></i> Vérifier et terminer
                            </button>

                            <button type="button" class="btn btn-link w-100" onclick="document.getElementById('generate-step').style.display='block'; document.getElementById('qr-step').style.display='none'; document.getElementById('verify-step').style.display='none';">
                                Recommencer
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Codes de sauvegarde -->
            <div class="alert alert-danger mt-4" role="alert">
                <h6 class="alert-heading"><i class="fas fa-exclamation-triangle"></i> Codes de sauvegarde</h6>
                <p class="mb-2">Après vérification, vous recevrez 10 codes de sauvegarde à conserver en sécurité.</p>
                <p class="mb-0 small">Ces codes vous permettront d'accéder à votre compte si vous perdez l'accès à votre authenticateur.</p>
            </div>

            <!-- Indicateur de progression -->
            <div class="mt-4">
                <div class="progress" style="height: 25px;">
                    <div class="progress-bar bg-warning" style="width: 100%">
                        <span class="position-absolute start-50 translate-middle-x">Étape 3/3</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('generate-btn').addEventListener('click', function() {
        fetch('{{ route("verification.otp.generate") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('secret-code').textContent = data.secret;
            document.getElementById('qr-image').src = data.qr_code;
            
            document.getElementById('generate-step').style.display = 'none';
            document.getElementById('qr-step').style.display = 'block';
            document.getElementById('verify-step').style.display = 'block';
            document.getElementById('qr-code').style.display = 'block';
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erreur lors de la génération du QR code');
        });
    });
</script>
@endsection
