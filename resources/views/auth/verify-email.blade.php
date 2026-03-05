@extends('layouts.app')

@section('title', 'Vérification Email')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0"><i class="fas fa-envelope"></i> Étape 1: Vérification Email</h4>
                </div>
                <div class="card-body p-4">
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> {!! $message !!}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if ($message = Session::get('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="alert alert-info" role="alert">
                        <i class="fas fa-info-circle"></i> Nous allons vous envoyer un code OTP à votre adresse email
                    </div>

                    <!-- Étape d'envoi -->
                    <div id="send-step">
                        <p class="text-muted">Un code OTP à 6 chiffres sera envoyé à votre adresse email.</p>
                        <form id="send-form" method="POST" action="{{ route('verification.email.send') }}">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ $user_id }}">
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-paper-plane"></i> Envoyer le code
                            </button>
                        </form>
                    </div>

                    <!-- Étape de vérification -->
                    <div id="verify-step" style="display: none;">
                        <form method="POST" action="{{ route('verification.email') }}" novalidate>
                            @csrf
                            <div class="mb-3">
                                <label for="otp" class="form-label">Code OTP (6 chiffres)</label>
                                <input type="text" class="form-control form-control-lg text-center @error('otp') is-invalid @enderror" 
                                       id="otp" name="otp" placeholder="000000" 
                                       maxlength="6" inputmode="numeric" required autofocus>
                                @error('otp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted d-block mt-2">
                                    Le code expire dans 10 minutes
                                </small>
                            </div>

                            <button type="submit" class="btn btn-success w-100 mb-2">
                                <i class="fas fa-check"></i> Vérifier
                            </button>

                            <button type="button" class="btn btn-link w-100" onclick="document.getElementById('send-step').style.display='block'; document.getElementById('verify-step').style.display='none';">
                                Renvoyer le code
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Indicateur de progression -->
            <div class="mt-4">
                <div class="progress" style="height: 25px;">
                    <div class="progress-bar bg-success" style="width: 33%">
                        <span class="position-absolute start-50 translate-middle-x">Étape 1/3</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('send-form').addEventListener('submit', function(e) {
    e.preventDefault();

    fetch('{{ route("verification.email.send") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ user_id: {{ $user_id }} })
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            alert('Erreur: ' + data.error);
            return;
        }
        document.getElementById('send-step').style.display = 'none';
        document.getElementById('verify-step').style.display = 'block';

        // En dev, afficher le code directement
        if (data.otp) {
            document.getElementById('otp').value = data.otp;
            alert('DEV MODE - Code OTP: ' + data.otp);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Erreur réseau, vérifiez la console.');
    });
});
</script>
@endsection
