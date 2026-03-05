@extends('layouts.app')

@section('title', 'Détails du produit')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-box"></i> {{ $product->name }}</h2>
    </div>
    <div class="col-md-4 text-end">
        @if(auth()->user()->isAdmin() || auth()->user()->role?->slug === 'manager')
            <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Modifier
            </a>
        @endif
        <a href="{{ route('products.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Infos générales -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Informations générales</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Référence:</strong> {{ $product->reference }}<br>
                        <strong>Nom:</strong> {{ $product->name }}<br>
                        <strong>Unité:</strong> {{ $product->unit }}
                    </div>
                    <div class="col-md-6">
                        <strong>Catégorie:</strong> {{ $product->category?->name ?? '-' }}<br>
                        <strong>Fournisseur:</strong> {{ $product->supplier?->name ?? '-' }}<br>
                        <strong>Statut:</strong> 
                        @if($product->is_active)
                            <span class="badge bg-success">Actif</span>
                        @else
                            <span class="badge bg-danger">Inactif</span>
                        @endif
                    </div>
                </div>

                @if($product->description)
                    <hr>
                    <strong>Description:</strong>
                    <p class="text-muted">{{ $product->description }}</p>
                @endif
            </div>
        </div>

        <!-- Prix et marges -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Prix et marges</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <p class="text-muted mb-1">Prix d'achat</p>
                        <h4>{{ number_format($product->purchase_price, 2) }} €</h4>
                    </div>
                    <div class="col-md-4 text-center">
                        <p class="text-muted mb-1">Prix de vente</p>
                        <h4>{{ number_format($product->sale_price, 2) }} €</h4>
                    </div>
                    <div class="col-md-4 text-center">
                        <p class="text-muted mb-1">Marge</p>
                        <h4>
                            @if($product->margin > 0)
                                <span class="text-success">{{ $product->margin }}%</span>
                            @else
                                <span class="text-danger">{{ $product->margin }}%</span>
                            @endif
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock -->
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Gestion du stock</h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <strong>Quantité en stock:</strong>
                        @if($product->is_low_stock)
                            <span class="badge bg-warning fs-5">{{ $product->stock_quantity }} {{ $product->unit }}</span>
                        @else
                            <span class="fs-5">{{ $product->stock_quantity }} {{ $product->unit }}</span>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <strong>Stock minimum:</strong> {{ $product->stock_min }} {{ $product->unit }}
                    </div>
                </div>

                @if(auth()->user()->isAdmin() || auth()->user()->role?->slug === 'manager')
                    <hr>
                    <h6>Ajuster le stock</h6>
                    <form action="{{ route('products.adjustStock', $product) }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <select name="type" class="form-select form-select-sm" required>
                                    <option value="">-- Type --</option>
                                    <option value="in">Entrée (+)</option>
                                    <option value="out">Sortie (-)</option>
                                    <option value="adjustment">Correction</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <input type="number" name="quantity" class="form-control form-control-sm" 
                                       placeholder="Quantité" min="1" required>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-sm btn-primary w-100">Ajuster</button>
                            </div>
                        </div>
                        <div class="col-md-12 mt-2">
                            <input type="text" name="reason" class="form-control form-control-sm" 
                                   placeholder="Raison (optionnel)">
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <!-- Historique des mouvements -->
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Historique des mouvements (20 derniers)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Quantité</th>
                                <th>Avant</th>
                                <th>Après</th>
                                <th>Raison</th>
                                <th>Utilisateur</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($movements as $movement)
                                <tr>
                                    <td><small>{{ $movement->created_at->format('d/m/Y H:i') }}</small></td>
                                    <td>
                                        @if($movement->type === 'in')
                                            <span class="badge bg-success">Entrée</span>
                                        @elseif($movement->type === 'out')
                                            <span class="badge bg-danger">Sortie</span>
                                        @else
                                            <span class="badge bg-secondary">Correction</span>
                                        @endif
                                    </td>
                                    <td>{{ $movement->quantity }}</td>
                                    <td>{{ $movement->stock_before }}</td>
                                    <td>{{ $movement->stock_after }}</td>
                                    <td><small>{{ $movement->reason ?? '-' }}</small></td>
                                    <td><small>{{ $movement->user->name ?? '-' }}</small></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-3">Aucun mouvement</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Image -->
    <div class="col-lg-4">
        @if($product->image)
            <div class="card mb-4">
                <div class="card-body text-center">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                         class="img-fluid rounded" style="max-height: 300px;">
                </div>
            </div>
        @else
            <div class="card mb-4 bg-light text-center">
                <div class="card-body py-5">
                    <i class="fas fa-image" style="font-size: 3rem; color: #ccc;"></i>
                    <p class="text-muted mt-3">Aucune image</p>
                </div>
            </div>
        @endif

        <!-- Infos supplémentaires -->
        <div class="card">
            <div class="card-body">
                <p class="text-muted small"><strong>Créé:</strong> {{ $product->created_at->format('d/m/Y H:i') }}</p>
                <p class="text-muted small"><strong>Modifié:</strong> {{ $product->updated_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
