@extends('layouts.app')

@section('title', 'Gestion des Fournisseurs')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-truck"></i> Gestion des Fournisseurs</h2>
    </div>
    <div class="col-md-4 text-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSupplierModal">
            <i class="fas fa-plus"></i> Ajouter un fournisseur
        </button>
    </div>
</div>

<!-- Tableau des fournisseurs -->
<div class="card">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-12">
                <input type="search" class="form-control" placeholder="Rechercher un fournisseur...">
            </div>
        </div>

        <table class="table table-hover">
            <thead>
                <tr class="table-light">
                    <th>Nom du fournisseur</th>
                    <th>Contact</th>
                    <th>Téléphone</th>
                    <th>Email</th>
                    <th>Nombre de produits</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Exemple Fournisseur</td>
                    <td>Jean Dupont</td>
                    <td>+33 6 12 34 56 78</td>
                    <td>contact@fournisseur.fr</td>
                    <td><span class="badge bg-success">45</span></td>
                    <td>
                        <button class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Ajouter fournisseur -->
<div class="modal fade" id="addSupplierModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ajouter un fournisseur</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="supplierName" class="form-label">Nom du fournisseur</label>
                        <input type="text" class="form-control" id="supplierName" required>
                    </div>
                    <div class="mb-3">
                        <label for="contactName" class="form-label">Nom du contact</label>
                        <input type="text" class="form-control" id="contactName" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Téléphone</label>
                        <input type="tel" class="form-control" id="phone" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Adresse</label>
                        <textarea class="form-control" id="address" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
