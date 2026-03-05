@extends('layouts.app')

@section('title', 'Gestion des Factures')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-file-invoice"></i> Gestion des Factures</h2>
    </div>
    <div class="col-md-4 text-end">
        <button class="btn btn-primary">
            <i class="fas fa-download"></i> Exporter en PDF
        </button>
    </div>
</div>

<!-- Tableau des factures -->
<div class="card">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <input type="search" class="form-control" placeholder="Rechercher une facture...">
            </div>
            <div class="col-md-6">
                <input type="date" class="form-control">
            </div>
        </div>

        <table class="table table-hover">
            <thead>
                <tr class="table-light">
                    <th>N° Facture</th>
                    <th>Date</th>
                    <th>Client</th>
                    <th>Montant TTC</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#FAC001</td>
                    <td>01/03/2026</td>
                    <td>Client</td>
                    <td>120,00 €</td>
                    <td><span class="badge bg-success">Payée</span></td>
                    <td>
                        <button class="btn btn-sm btn-info"><i class="fas fa-eye"></i></button>
                        <button class="btn btn-sm btn-primary"><i class="fas fa-print"></i></button>
                        <button class="btn btn-sm btn-warning"><i class="fas fa-download"></i></button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
