@extends('layouts.app')

@section('title', 'Gestion des Fournisseurs')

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
    --success: #00c896;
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
  .btn-add:hover { background:#c73652; transform:translateY(-1px); box-shadow:0 6px 20px rgba(233,69,96,.4); }

  /* Card */
  .card-custom { background:var(--surface); border-radius:var(--radius); box-shadow:var(--shadow); border:1px solid var(--border); overflow:hidden; }
  .card-body { padding:1.5rem; }

  /* Search */
  .filter-row { display:flex; gap:1rem; margin-bottom:1.5rem; }
  .search-wrap { position:relative; flex:1; }
  .search-wrap i { position:absolute; left:.9rem; top:50%; transform:translateY(-50%); color:var(--text-muted); font-size:.9rem; }
  .search-input { width:100%; padding:.6rem .9rem .6rem 2.4rem; border:1.5px solid var(--border); border-radius:var(--radius-sm); font-size:.92rem; background:var(--surface-2); transition:border-color .2s,box-shadow .2s; outline:none; }
  .search-input:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(233,69,96,.1); background:#fff; }
  .btn-search { background:var(--accent); color:#fff; border:none; border-radius:var(--radius-sm); padding:.6rem 1rem; cursor:pointer; font-weight:600; transition:background .2s; }
  .btn-search:hover { background:#c73652; }

  /* Table */
  .data-table { width:100%; border-collapse:collapse; }
  .data-table thead th { font-size:.78rem; font-weight:700; text-transform:uppercase; letter-spacing:.08em; color:var(--text-muted); padding:.75rem 1rem; border-bottom:2px solid var(--border); background:var(--surface-2); white-space:nowrap; }
  .data-table tbody tr { border-bottom:1px solid var(--border); transition:background .15s; }
  .data-table tbody tr:last-child { border-bottom:none; }
  .data-table tbody tr:hover { background:#fafafe; }
  .data-table td { padding:.85rem 1rem; font-size:.93rem; vertical-align:middle; }
  .ref-code { font-family:'Syne',monospace; font-weight:700; color:var(--text-muted); font-size:.85rem; }
  .fw-semibold { font-weight:600; }

  /* Badge */
  .badge-count { display:inline-block; padding:.28rem .72rem; border-radius:100px; font-size:.78rem; font-weight:600; background:#e8f0ff; color:#3a5fc8; }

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

  /* Empty state */
  .empty-state { text-align:center; padding:3rem 1rem; color:var(--text-muted); }
  .empty-state i { font-size:3rem; margin-bottom:1rem; opacity:.4; }
  .empty-state p { font-size:1rem; margin:0; }

  /* Modal */
  .modal-content { border:none; border-radius:var(--radius); box-shadow:var(--shadow-lg); overflow:hidden; }
  .modal-header { background:var(--primary); color:#fff; padding:1.1rem 1.5rem; border:none; }
  .modal-header .modal-title { font-family:'Syne',sans-serif; font-weight:700; font-size:1.1rem; }
  .modal-header .btn-close { filter:invert(1) brightness(2); opacity:.7; }
  .modal-header .btn-close:hover { opacity:1; }
  .modal-body { padding:1.5rem; }
  .modal-body label { font-size:.85rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:.05em; margin-bottom:.35rem; display:block; }
  .modal-body .form-control { border:1.5px solid var(--border); border-radius:var(--radius-sm); padding:.6rem .9rem; font-family:'DM Sans',sans-serif; font-size:.93rem; transition:border-color .2s,box-shadow .2s; background:var(--surface-2); width:100%; }
  .modal-body .form-control:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(233,69,96,.1); background:#fff; outline:none; }
  .modal-footer { padding:1rem 1.5rem; border-top:1px solid var(--border); background:var(--surface-2); }
  .btn-cancel { background:var(--surface); border:1.5px solid var(--border); border-radius:var(--radius-sm); padding:.55rem 1.1rem; font-family:'DM Sans',sans-serif; font-weight:600; color:var(--text-muted); cursor:pointer; transition:border-color .18s,color .18s; }
  .btn-cancel:hover { border-color:var(--accent); color:var(--accent); }
  .btn-submit { background:var(--accent); color:#fff; border:none; border-radius:var(--radius-sm); padding:.55rem 1.3rem; font-family:'DM Sans',sans-serif; font-weight:700; cursor:pointer; transition:background .18s; box-shadow:0 4px 14px rgba(233,69,96,.3); }
  .btn-submit:hover { background:#c73652; }
  .is-invalid { border-color:var(--accent) !important; }
  .invalid-feedback { color:var(--accent); font-size:.82rem; margin-top:.3rem; }
</style>

{{-- ── Header ── --}}
<div class="page-header">
  <h2><i class="fas fa-truck"></i> Gestion des Fournisseurs</h2>
  <button class="btn-add" data-bs-toggle="modal" data-bs-target="#modalAjout">
    <i class="fas fa-plus"></i> Ajouter un fournisseur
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

    {{-- Recherche --}}
    <form method="GET" action="{{ route('fournisseurs.index') }}">
      <div class="filter-row">
        <div class="search-wrap">
          <i class="fas fa-search"></i>
          <input type="search" name="search" class="search-input"
                 placeholder="Rechercher par nom, email, ville…"
                 value="{{ request('search') }}">
        </div>
        <button type="submit" class="btn-search"><i class="fas fa-search"></i></button>
      </div>
    </form>

    {{-- Tableau --}}
    <table class="data-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Nom</th>
          <th>Email</th>
          <th>Téléphone</th>
          <th>Ville</th>
          <th>Produits</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($fournisseurs as $fournisseur)
          <tr>
            <td><span class="ref-code">#{{ str_pad($fournisseur->id, 3, '0', STR_PAD_LEFT) }}</span></td>
            <td><span class="fw-semibold">{{ $fournisseur->nom }}</span></td>
            <td>{{ $fournisseur->email ?? '—' }}</td>
            <td>{{ $fournisseur->telephone ?? '—' }}</td>
            <td>{{ $fournisseur->ville ?? '—' }}</td>
            <td><span class="badge-count">{{ $fournisseur->produits_count }}</span></td>
            <td>
              {{-- Bouton Modifier --}}
              <button class="btn-icon btn-edit"
                      data-bs-toggle="modal"
                      data-bs-target="#modalEdit{{ $fournisseur->id }}"
                      title="Modifier">
                <i class="fas fa-edit"></i>
              </button>

              {{-- Bouton Supprimer --}}
              <form method="POST" action="{{ route('fournisseurs.destroy', $fournisseur) }}"
                    style="display:inline"
                    onsubmit="return confirm('Supprimer ce fournisseur ?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-icon btn-del" title="Supprimer">
                  <i class="fas fa-trash"></i>
                </button>
              </form>
            </td>
          </tr>

          {{-- Modal Modifier --}}
          <div class="modal fade" id="modalEdit{{ $fournisseur->id }}" tabindex="-1">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Modifier le fournisseur</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('fournisseurs.update', $fournisseur) }}">
                  @csrf @method('PUT')
                  <div class="modal-body">
                    <div class="mb-3">
                      <label>Nom *</label>
                      <input type="text" name="nom" class="form-control" value="{{ $fournisseur->nom }}" required>
                    </div>
                    <div class="mb-3">
                      <label>Email</label>
                      <input type="email" name="email" class="form-control" value="{{ $fournisseur->email }}">
                    </div>
                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label>Téléphone</label>
                        <input type="text" name="telephone" class="form-control" value="{{ $fournisseur->telephone }}">
                      </div>
                      <div class="col-md-6 mb-3">
                        <label>Ville</label>
                        <input type="text" name="ville" class="form-control" value="{{ $fournisseur->ville }}">
                      </div>
                    </div>
                    <div class="mb-3">
                      <label>Adresse</label>
                      <input type="text" name="adresse" class="form-control" value="{{ $fournisseur->adresse }}">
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
            <td colspan="7">
              <div class="empty-state">
                <i class="fas fa-truck"></i>
                <p>Aucun fournisseur trouvé.</p>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>

    {{-- Pagination --}}
    @if($fournisseurs->hasPages())
      <nav class="pagination-wrap">
        {{-- Précédent --}}
        <a href="{{ $fournisseurs->previousPageUrl() ?? '#' }}"
           class="pg-btn pg-arrow prev {{ $fournisseurs->onFirstPage() ? 'pg-disabled' : '' }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="15 18 9 12 15 6"/></svg>
          Précédent
        </a>

        {{-- Pages --}}
        @foreach($fournisseurs->getUrlRange(1, $fournisseurs->lastPage()) as $page => $url)
          <a href="{{ $url }}" class="pg-btn {{ $page == $fournisseurs->currentPage() ? 'pg-active' : '' }}">
            {{ $page }}
          </a>
        @endforeach

        {{-- Suivant --}}
        <a href="{{ $fournisseurs->nextPageUrl() ?? '#' }}"
           class="pg-btn pg-arrow next {{ !$fournisseurs->hasMorePages() ? 'pg-disabled' : '' }}">
          Suivant
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="9 18 15 12 9 6"/></svg>
        </a>
      </nav>
    @endif

  </div>
</div>

{{-- ── Modal Ajouter ── --}}
<div class="modal fade" id="modalAjout" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Ajouter un fournisseur</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="{{ route('fournisseurs.store') }}">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label>Nom *</label>
            <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                   value="{{ old('nom') }}" placeholder="Ex : Tech Fournisseur SARL" required>
            @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" placeholder="contact@fournisseur.com">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label>Téléphone</label>
              <input type="text" name="telephone" class="form-control" value="{{ old('telephone') }}" placeholder="+229 XX XX XX XX">
            </div>
            <div class="col-md-6 mb-3">
              <label>Ville</label>
              <input type="text" name="ville" class="form-control" value="{{ old('ville') }}" placeholder="Cotonou">
            </div>
          </div>
          <div class="mb-3">
            <label>Adresse</label>
            <input type="text" name="adresse" class="form-control" value="{{ old('adresse') }}" placeholder="Rue, quartier…">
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

{{-- Rouvrir le modal si erreur de validation --}}
@if($errors->any())
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var modal = new bootstrap.Modal(document.getElementById('modalAjout'));
    modal.show();
  });
</script>
@endif

@endsection