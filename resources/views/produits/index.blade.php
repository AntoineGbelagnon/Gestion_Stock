@extends('layouts.app')

@section('title', 'Gestion des Produits')

@section('content')

<style>
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&family=Syne:wght@600;700;800&display=swap');

  :root {
    --primary: #1a1a2e;
    --accent: #e94560;
    --surface: #ffffff;
    --surface-2: #f7f7fb;
    --border: #e8e8f0;
    --text-main: #1a1a2e;
    --text-muted: #8888aa;
    --radius: 14px;
    --radius-sm: 8px;
    --shadow: 0 4px 24px rgba(26,26,46,.07);
    --shadow-lg: 0 12px 40px rgba(26,26,46,.13);
  }
  * { font-family: 'DM Sans', sans-serif; box-sizing: border-box; }

  /* Header */
  .page-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:2rem; padding-bottom:1.25rem; border-bottom:2px solid var(--border); }
  .page-header h2 { font-family:'Syne',sans-serif; font-weight:800; font-size:1.75rem; color:var(--primary); margin:0; letter-spacing:-.5px; }
  .page-header h2 i { color:var(--accent); margin-right:.5rem; }

  /* Alert */
  .alert-custom { padding:.9rem 1.2rem; border-radius:var(--radius-sm); margin-bottom:1.25rem; font-weight:500; font-size:.93rem; display:flex; align-items:center; gap:.6rem; }
  .alert-success { background:#e8faf5; color:#00a87a; border-left:4px solid #00c896; }
  .alert-error   { background:#fff0f3; color:var(--accent); border-left:4px solid var(--accent); }

  /* Btn add */
  .btn-add { display:inline-flex; align-items:center; gap:.5rem; background:var(--accent); color:#fff; border:none; border-radius:var(--radius-sm); padding:.6rem 1.25rem; font-weight:600; font-size:.95rem; cursor:pointer; transition:background .2s,transform .15s,box-shadow .2s; box-shadow:0 4px 14px rgba(233,69,96,.3); }
  .btn-add:hover { background:#c73652; transform:translateY(-1px); }

  /* Card */
  .card-custom { background:var(--surface); border-radius:var(--radius); box-shadow:var(--shadow); border:1px solid var(--border); overflow:hidden; }
  .card-body { padding:1.5rem; }

  /* Filters */
  .filter-row { display:flex; gap:.75rem; margin-bottom:1.5rem; flex-wrap:wrap; }
  .search-wrap { position:relative; flex:1; min-width:200px; }
  .search-wrap i { position:absolute; left:.9rem; top:50%; transform:translateY(-50%); color:var(--text-muted); font-size:.9rem; }
  .search-input { width:100%; padding:.6rem .9rem .6rem 2.4rem; border:1.5px solid var(--border); border-radius:var(--radius-sm); font-size:.92rem; background:var(--surface-2); outline:none; transition:border-color .2s,box-shadow .2s; }
  .search-input:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(233,69,96,.1); background:#fff; }

  .select-wrap { position:relative; }
  .select-wrap .chev { position:absolute; right:.9rem; top:50%; transform:translateY(-50%); color:var(--text-muted); font-size:.8rem; pointer-events:none; }
  .custom-select { padding:.6rem 2.4rem .6rem .9rem; border:1.5px solid var(--border); border-radius:var(--radius-sm); font-size:.92rem; font-family:'DM Sans',sans-serif; background:var(--surface-2); appearance:none; cursor:pointer; outline:none; transition:border-color .2s; }
  .custom-select:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(233,69,96,.1); background:#fff; }

  .btn-search { background:var(--accent); color:#fff; border:none; border-radius:var(--radius-sm); padding:.6rem 1rem; cursor:pointer; font-weight:600; transition:background .2s; }
  .btn-search:hover { background:#c73652; }
  .btn-reset { background:var(--surface-2); color:var(--text-muted); border:1.5px solid var(--border); border-radius:var(--radius-sm); padding:.6rem 1rem; cursor:pointer; font-weight:600; transition:all .2s; text-decoration:none; display:inline-flex; align-items:center; }
  .btn-reset:hover { border-color:var(--accent); color:var(--accent); }

  /* Table */
  .data-table { width:100%; border-collapse:collapse; }
  .data-table thead th { font-size:.78rem; font-weight:700; text-transform:uppercase; letter-spacing:.08em; color:var(--text-muted); padding:.75rem 1rem; border-bottom:2px solid var(--border); background:var(--surface-2); white-space:nowrap; }
  .data-table tbody tr { border-bottom:1px solid var(--border); transition:background .15s; }
  .data-table tbody tr:last-child { border-bottom:none; }
  .data-table tbody tr:hover { background:#fafafe; }
  .data-table td { padding:.85rem 1rem; font-size:.93rem; vertical-align:middle; }
  .ref-code { font-family:'Syne',monospace; font-weight:700; color:var(--text-muted); font-size:.85rem; }
  .fw-semibold { font-weight:600; }

  /* Product image */
  .product-img { width:40px; height:40px; border-radius:var(--radius-sm); object-fit:cover; border:1px solid var(--border); }
  .product-img-placeholder { width:40px; height:40px; border-radius:var(--radius-sm); background:var(--surface-2); border:1px solid var(--border); display:flex; align-items:center; justify-content:center; color:var(--text-muted); font-size:.9rem; }

  /* Badges */
  .badge-cat { display:inline-block; padding:.28rem .72rem; border-radius:100px; font-size:.78rem; font-weight:600; }
  .badge-cat.alimentation { background:#e8faf5; color:#00a87a; }
  .badge-cat.hygiene { background:#e8f0ff; color:#3a5fc8; }
  .badge-cat.electronique { background:#fff0f3; color:var(--accent); }
  .badge-cat.bureau { background:#fff8e8; color:#c88a00; }
  .badge-cat.default { background:#f0f0f8; color:var(--text-muted); }

  .badge-stock { display:inline-block; padding:.28rem .72rem; border-radius:100px; font-size:.78rem; font-weight:600; }
  .badge-stock.ok  { background:#e8faf5; color:#00a87a; }
  .badge-stock.low { background:#fff8e8; color:#c88a00; }
  .badge-stock.out { background:#fff0f3; color:var(--accent); }

  /* Actions */
  .btn-icon { display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; border-radius:var(--radius-sm); border:none; cursor:pointer; transition:background .18s,transform .12s; font-size:.85rem; }
  .btn-icon:active { transform:scale(.93); }
  .btn-edit { background:#fff8e8; color:#c88a00; margin-right:4px; }
  .btn-edit:hover { background:#ffe8b0; }
  .btn-del  { background:#fff0f3; color:var(--accent); }
  .btn-del:hover { background:#ffd5df; }

  /* Pagination */
  .pagination-wrap { display:flex; align-items:center; justify-content:center; gap:.4rem; padding-top:1.5rem; border-top:1px solid var(--border); margin-top:1rem; }
  .pg-btn { display:inline-flex; align-items:center; justify-content:center; min-width:38px; height:38px; padding:0 .6rem; border:1.5px solid var(--border); border-radius:var(--radius-sm); background:var(--surface); color:var(--text-main); font-size:.88rem; font-weight:500; cursor:pointer; text-decoration:none; transition:border-color .18s,background .18s,color .18s,box-shadow .18s,transform .12s; user-select:none; }
  .pg-btn:hover:not(.pg-disabled):not(.pg-active) { border-color:var(--accent); color:var(--accent); background:#fff5f7; transform:translateY(-1px); box-shadow:0 3px 10px rgba(233,69,96,.12); }
  .pg-btn.pg-active { background:var(--accent); border-color:var(--accent); color:#fff; font-weight:700; box-shadow:0 4px 14px rgba(233,69,96,.35); cursor:default; }
  .pg-btn.pg-disabled { opacity:.38; cursor:not-allowed; background:var(--surface-2); pointer-events:none; }
  .pg-arrow { gap:.35rem; font-weight:600; }
  .pg-arrow svg { width:16px; height:16px; stroke-width:2.5; flex-shrink:0; transition:transform .18s; }
  .pg-arrow.prev:hover:not(.pg-disabled) svg { transform:translateX(-3px); }
  .pg-arrow.next:hover:not(.pg-disabled) svg { transform:translateX(3px); }

  /* Empty */
  .empty-state { text-align:center; padding:3rem 1rem; color:var(--text-muted); }
  .empty-state i { font-size:3rem; margin-bottom:1rem; opacity:.4; }

  /* Modal */
  .modal-content { border:none; border-radius:var(--radius); box-shadow:var(--shadow-lg); overflow:hidden; }
  .modal-header { background:var(--primary); color:#fff; padding:1.1rem 1.5rem; border:none; }
  .modal-header .modal-title { font-family:'Syne',sans-serif; font-weight:700; font-size:1.1rem; }
  .modal-header .btn-close { filter:invert(1) brightness(2); opacity:.7; }
  .modal-header .btn-close:hover { opacity:1; }
  .modal-body { padding:1.5rem; }
  .modal-body label { font-size:.85rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:.05em; margin-bottom:.35rem; display:block; }
  .modal-body .form-control,
  .modal-body .form-select { border:1.5px solid var(--border); border-radius:var(--radius-sm); padding:.6rem .9rem; font-family:'DM Sans',sans-serif; font-size:.93rem; background:var(--surface-2); width:100%; transition:border-color .2s,box-shadow .2s; }
  .modal-body .form-control:focus,
  .modal-body .form-select:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(233,69,96,.1); background:#fff; outline:none; }
  .modal-body .form-select { appearance:none; background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' viewBox='0 0 24 24' stroke='%238888aa' stroke-width='2.5'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E"); background-repeat:no-repeat; background-position:right .75rem center; background-size:1rem; padding-right:2.5rem; }
  .modal-footer { padding:1rem 1.5rem; border-top:1px solid var(--border); background:var(--surface-2); }
  .btn-cancel { background:var(--surface); border:1.5px solid var(--border); border-radius:var(--radius-sm); padding:.55rem 1.1rem; font-family:'DM Sans',sans-serif; font-weight:600; color:var(--text-muted); cursor:pointer; transition:border-color .18s,color .18s; }
  .btn-cancel:hover { border-color:var(--accent); color:var(--accent); }
  .btn-submit { background:var(--accent); color:#fff; border:none; border-radius:var(--radius-sm); padding:.55rem 1.3rem; font-family:'DM Sans',sans-serif; font-weight:700; cursor:pointer; transition:background .18s; box-shadow:0 4px 14px rgba(233,69,96,.3); }
  .btn-submit:hover { background:#c73652; }
  .is-invalid { border-color:var(--accent) !important; }
  .invalid-feedback { color:var(--accent); font-size:.82rem; margin-top:.3rem; }

  /* Switch actif */
  .switch-label { display:flex; align-items:center; gap:.6rem; cursor:pointer; font-size:.93rem; font-weight:500; color:var(--text-main); text-transform:none; letter-spacing:0; }
  .switch-label input[type="checkbox"] { width:36px; height:20px; accent-color:var(--accent); cursor:pointer; }
</style>

{{-- ── Header ── --}}
<div class="page-header">
  <h2><i class="fas fa-box"></i> Gestion des Produits</h2>
  <button class="btn-add" data-bs-toggle="modal" data-bs-target="#modalAjout">
    <i class="fas fa-plus"></i> Ajouter un produit
  </button>
</div>

{{-- ── Alertes ── --}}
@if(session('success'))
  <div class="alert-custom alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
@endif
@if(session('error'))
  <div class="alert-custom alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
@endif

{{-- ── Card ── --}}
<div class="card-custom">
  <div class="card-body">

    {{-- Filtres --}}
    <form method="GET" action="{{ route('produits.index') }}" id="filterForm">
      <div class="filter-row">
        <div class="search-wrap">
          <i class="fas fa-search"></i>
          <input type="search" name="search" class="search-input"
                 placeholder="Référence, nom du produit…"
                 value="{{ request('search') }}">
        </div>
        <div class="select-wrap">
          <select name="categorie_id" class="custom-select">
            <option value="">Toutes les catégories</option>
            @foreach($categories as $cat)
              <option value="{{ $cat->id }}" {{ request('categorie_id') == $cat->id ? 'selected' : '' }}>
                {{ $cat->nom }}
              </option>
            @endforeach
          </select>
          <i class="fas fa-chevron-down chev"></i>
        </div>
        <div class="select-wrap">
          <select name="stock" class="custom-select">
            <option value="">Tous les stocks</option>
            <option value="low" {{ request('stock') === 'low' ? 'selected' : '' }}>Stock faible</option>
            <option value="out" {{ request('stock') === 'out' ? 'selected' : '' }}>Rupture</option>
          </select>
          <i class="fas fa-chevron-down chev"></i>
        </div>
        <button type="submit" class="btn-search"><i class="fas fa-search"></i></button>
        @if(request()->hasAny(['search','categorie_id','stock']))
          <a href="{{ route('produits.index') }}" class="btn-reset"><i class="fas fa-times me-1"></i>Réinitialiser</a>
        @endif
      </div>
    </form>

    {{-- Tableau --}}
    <table class="data-table">
      <thead>
        <tr>
          <th>Réf.</th>
          <th>Image</th>
          <th>Nom produit</th>
          <th>Catégorie</th>
          <th>Fournisseur</th>
          <th>Prix achat</th>
          <th>Prix vente</th>
          <th>Stock</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($produits as $produit)
          @php
            $catSlug = $produit->categorie?->identifiant ?? '';
            $catClass = match(true) {
              str_contains($catSlug, 'aliment') => 'alimentation',
              str_contains($catSlug, 'hygiene') => 'hygiene',
              str_contains($catSlug, 'electron') => 'electronique',
              str_contains($catSlug, 'bureau') => 'bureau',
              default => 'default',
            };
          @endphp
          <tr>
            <td><span class="ref-code">{{ $produit->reference }}</span></td>
            <td>
              @if($produit->image)
                <img src="{{ Storage::url($produit->image) }}" alt="{{ $produit->nom }}" class="product-img">
              @else
                <div class="product-img-placeholder"><i class="fas fa-image"></i></div>
              @endif
            </td>
            <td><span class="fw-semibold">{{ $produit->nom }}</span></td>
            <td>
              @if($produit->categorie)
                <span class="badge-cat {{ $catClass }}">{{ $produit->categorie->nom }}</span>
              @else
                <span style="color:var(--text-muted)">—</span>
              @endif
            </td>
            <td>{{ $produit->fournisseur?->nom ?? '—' }}</td>
            <td style="color:var(--text-muted)">{{ number_format($produit->prix_achat, 2, ',', ' ') }} €</td>
            <td class="fw-semibold">{{ number_format($produit->prix_vente, 2, ',', ' ') }} €</td>
            <td>
              <span class="badge-stock {{ $produit->statut_stock }}">
                {{ $produit->quantite_stock }} {{ $produit->unite }}
              </span>
            </td>
            <td>
              {{-- Modifier --}}
              <button class="btn-icon btn-edit"
                      data-bs-toggle="modal"
                      data-bs-target="#modalEdit{{ $produit->id }}"
                      title="Modifier">
                <i class="fas fa-edit"></i>
              </button>

              {{-- Supprimer --}}
              <form method="POST" action="{{ route('produits.destroy', $produit) }}"
                    style="display:inline"
                    onsubmit="return confirm('Supprimer ce produit ?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-icon btn-del" title="Supprimer">
                  <i class="fas fa-trash"></i>
                </button>
              </form>
            </td>
          </tr>

          {{-- Modal Modifier --}}
          <div class="modal fade" id="modalEdit{{ $produit->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Modifier le produit</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('produits.update', $produit) }}" enctype="multipart/form-data">
                  @csrf @method('PUT')
                  <div class="modal-body">
                    <div class="row">
                      <div class="col-md-8 mb-3">
                        <label>Nom du produit *</label>
                        <input type="text" name="nom" class="form-control" value="{{ $produit->nom }}" required>
                      </div>
                      <div class="col-md-4 mb-3">
                        <label>Référence *</label>
                        <input type="text" name="reference" class="form-control" value="{{ $produit->reference }}" required>
                      </div>
                    </div>
                    <div class="mb-3">
                      <label>Description</label>
                      <textarea name="description" class="form-control" rows="2">{{ $produit->description }}</textarea>
                    </div>
                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label>Catégorie</label>
                        <select name="categorie_id" class="form-select">
                          <option value="">— Aucune —</option>
                          @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $produit->categorie_id == $cat->id ? 'selected' : '' }}>
                              {{ $cat->nom }}
                            </option>
                          @endforeach
                        </select>
                      </div>
                      <div class="col-md-6 mb-3">
                        <label>Fournisseur</label>
                        <select name="fournisseur_id" class="form-select">
                          <option value="">— Aucun —</option>
                          @foreach($fournisseurs as $f)
                            <option value="{{ $f->id }}" {{ $produit->fournisseur_id == $f->id ? 'selected' : '' }}>
                              {{ $f->nom }}
                            </option>
                          @endforeach
                        </select>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-3 mb-3">
                        <label>Prix d'achat (€) *</label>
                        <input type="number" step="0.01" name="prix_achat" class="form-control" value="{{ $produit->prix_achat }}" required>
                      </div>
                      <div class="col-md-3 mb-3">
                        <label>Prix de vente (€) *</label>
                        <input type="number" step="0.01" name="prix_vente" class="form-control" value="{{ $produit->prix_vente }}" required>
                      </div>
                      <div class="col-md-3 mb-3">
                        <label>Stock actuel *</label>
                        <input type="number" name="quantite_stock" class="form-control" value="{{ $produit->quantite_stock }}" required>
                      </div>
                      <div class="col-md-3 mb-3">
                        <label>Stock minimum *</label>
                        <input type="number" name="stock_minimum" class="form-control" value="{{ $produit->stock_minimum }}" required>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-4 mb-3">
                        <label>Unité</label>
                        <input type="text" name="unite" class="form-control" value="{{ $produit->unite }}" placeholder="pcs, kg, l…">
                      </div>
                      <div class="col-md-8 mb-3">
                        <label>Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        @if($produit->image)
                          <small style="color:var(--text-muted)">Image actuelle : {{ basename($produit->image) }}</small>
                        @endif
                      </div>
                    </div>
                    <div>
                      <label class="switch-label">
                        <input type="checkbox" name="est_actif" value="1" {{ $produit->est_actif ? 'checked' : '' }}>
                        Produit actif
                      </label>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn-submit"><i class="fas fa-save me-1"></i>Enregistrer</button>
                  </div>
                </form>
              </div>
            </div>
          </div>

        @empty
          <tr>
            <td colspan="9">
              <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <p>Aucun produit trouvé.</p>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>

    {{-- Pagination --}}
    @if($produits->hasPages())
      <nav class="pagination-wrap">
        <a href="{{ $produits->previousPageUrl() ?? '#' }}"
           class="pg-btn pg-arrow prev {{ $produits->onFirstPage() ? 'pg-disabled' : '' }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="15 18 9 12 15 6"/></svg>
          Précédent
        </a>

        @foreach($produits->getUrlRange(1, $produits->lastPage()) as $page => $url)
          <a href="{{ $url }}" class="pg-btn {{ $page == $produits->currentPage() ? 'pg-active' : '' }}">
            {{ $page }}
          </a>
        @endforeach

        <a href="{{ $produits->nextPageUrl() ?? '#' }}"
           class="pg-btn pg-arrow next {{ !$produits->hasMorePages() ? 'pg-disabled' : '' }}">
          Suivant
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="9 18 15 12 9 6"/></svg>
        </a>
      </nav>
    @endif

  </div>
</div>

{{-- ── Modal Ajouter ── --}}
<div class="modal fade" id="modalAjout" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Ajouter un produit</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="{{ route('produits.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label>Nom du produit *</label>
            <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                   value="{{ old('nom') }}" placeholder="Ex : Riz basmati 1kg" required>
            @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="2" placeholder="Description du produit…">{{ old('description') }}</textarea>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label>Catégorie</label>
              <select name="categorie_id" id="ajout_categorie_id" class="form-select">
                <option value="">— Aucune —</option>
                @foreach($categories as $cat)
                  <option value="{{ $cat->id }}" {{ old('categorie_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nom }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6 mb-3">
              <label>Fournisseur</label>
              <select name="fournisseur_id" class="form-select">
                <option value="">— Aucun —</option>
                @foreach($fournisseurs as $f)
                  <option value="{{ $f->id }}" {{ old('fournisseur_id') == $f->id ? 'selected' : '' }}>{{ $f->nom }}</option>
                @endforeach
              </select>
            </div>
          </div>

          {{-- Référence auto-générée --}}
          <div class="mb-3">
            <label>
              Référence
              <span style="color:var(--text-muted);font-size:.78rem;font-weight:400;text-transform:none;letter-spacing:0;margin-left:.4rem;">
                <i class="fas fa-magic"></i> Générée automatiquement
              </span>
            </label>
            <div style="position:relative;">
              <input type="text" id="refPreview" class="form-control"
                     style="background:var(--surface-2);color:var(--text-muted);font-family:'Syne',monospace;font-weight:700;letter-spacing:.05em;"
                     value="— sélectionnez une catégorie —" readonly>
              <span id="refLoader" style="display:none;position:absolute;right:.9rem;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.8rem;">
                <i class="fas fa-circle-notch fa-spin"></i>
              </span>
            </div>
            <small style="color:var(--text-muted);font-size:.78rem;">Attribuée automatiquement à la création selon la catégorie choisie.</small>
          </div>

          <div class="row">
            <div class="col-md-3 mb-3">
              <label>Prix d'achat (€) *</label>
              <input type="number" step="0.01" name="prix_achat" class="form-control @error('prix_achat') is-invalid @enderror"
                     value="{{ old('prix_achat') }}" placeholder="0,00" required>
              @error('prix_achat')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3 mb-3">
              <label>Prix de vente (€) *</label>
              <input type="number" step="0.01" name="prix_vente" class="form-control @error('prix_vente') is-invalid @enderror"
                     value="{{ old('prix_vente') }}" placeholder="0,00" required>
              @error('prix_vente')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3 mb-3">
              <label>Stock initial *</label>
              <input type="number" name="quantite_stock" class="form-control"
                     value="{{ old('quantite_stock', 0) }}" required>
            </div>
            <div class="col-md-3 mb-3">
              <label>Stock minimum *</label>
              <input type="number" name="stock_minimum" class="form-control"
                     value="{{ old('stock_minimum', 5) }}" required>
            </div>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label>Unité</label>
              <input type="text" name="unite" class="form-control"
                     value="{{ old('unite', 'pcs') }}" placeholder="pcs, kg, l…">
            </div>
            <div class="col-md-8 mb-3">
              <label>Image (optionnel)</label>
              <input type="file" name="image" class="form-control" accept="image/*">
            </div>
          </div>
          <div>
            <label class="switch-label">
              <input type="checkbox" name="est_actif" value="1" checked>
              Produit actif
            </label>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn-cancel" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn-submit"><i class="fas fa-plus me-1"></i>Ajouter</button>
        </div>
      </form>
    </div>
  </div>
</div>

@if($errors->any())
<script>
  document.addEventListener('DOMContentLoaded', function () {
    new bootstrap.Modal(document.getElementById('modalAjout')).show();
  });
</script>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {

  // ── Soumission auto des filtres ────────────────────────
  const filterForm = document.getElementById('filterForm');

  // Soumission immédiate quand on change un select
  filterForm.querySelectorAll('select').forEach(function(sel) {
    sel.addEventListener('change', function () {
      filterForm.submit();
    });
  });

  // Recherche avec debounce 400ms (pas besoin de cliquer sur la loupe)
  const searchInput = filterForm.querySelector('input[name="search"]');
  let searchTimer;
  searchInput.addEventListener('input', function () {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(function () {
      filterForm.submit();
    }, 400);
  });

  // ── Référence auto-générée (aperçu en temps réel) ──────
  const catSelect  = document.getElementById('ajout_categorie_id');
  const refPreview = document.getElementById('refPreview');
  const refLoader  = document.getElementById('refLoader');

  if (!catSelect) return;

  let debounceTimer;

  function fetchReference(categorieId) {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(function () {
      refLoader.style.display = 'inline';
      refPreview.value = '…';

      const url = '{{ route("produits.preview-reference") }}?categorie_id=' + (categorieId || '');

      fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.json())
        .then(data => { refPreview.value = data.reference; refLoader.style.display = 'none'; })
        .catch(() => { refPreview.value = 'Erreur'; refLoader.style.display = 'none'; });
    }, 300);
  }

  document.getElementById('modalAjout').addEventListener('show.bs.modal', function () {
    fetchReference(catSelect.value);
  });

  catSelect.addEventListener('change', function () {
    fetchReference(this.value);
  });
});
</script>

@endsection