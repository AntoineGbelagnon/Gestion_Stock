@extends('layouts.app')

@section('title', 'Inscription désactivée')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Inscription non disponible</h4>
                </div>
                <div class="card-body p-4">
                    <p class="mb-3">La création de nouveaux comptes se fait désormais depuis le tableau de bord par un administrateur.</p>
                    <a href="{{ route('login') }}" class="btn btn-primary">Retour à la connexion</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
