@extends('layouts.app')
@section('title', 'Ventes')
@section('content')
<style>
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&family=Syne:wght@700;800&display=swap');
  :root{--primary:#1a1a2e;--accent:#e94560;--surface:#fff;--surface-2:#f7f7fb;--border:#e8e8f0;--text-main:#1a1a2e;--text-muted:#8888aa;--radius:14px;--radius-sm:8px;--shadow:0 4px 24px rgba(26,26,46,.07);--shadow-lg:0 12px 40px rgba(26,26,46,.13);}
  *{font-family:'DM Sans',sans-serif;box-sizing:border-box;}
  .page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;padding-bottom:1.25rem;border-bottom:2px solid var(--border);}
  .page-header h2{font-family:'Syne',sans-serif;font-weight:800;font-size:1.75rem;color:var(--primary);margin:0;}
  .page-header h2 i{color:var(--accent);margin-right:.5rem;}
  .alert-custom{padding:.9rem 1.2rem;border-radius:var(--radius-sm);margin-bottom:1.25rem;font-weight:500;font-size:.93rem;display:flex;align-items:center;gap:.6rem;}
  .alert-success{background:#e8faf5;color:#00a87a;border-left:4px solid #00c896;}
  .alert-error{background:#fff0f3;color:var(--accent);border-left:4px solid var(--accent);}
  .stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.5rem;}
  @media(max-width:900px){.stats-grid{grid-template-columns:repeat(2,1fr);}}
  .stat-card{background:var(--surface);border-radius:var(--radius);border:1px solid var(--border);box-shadow:var(--shadow);padding:1.1rem 1.3rem;display:flex;align-items:center;gap:.9rem;transition:transform .18s,box-shadow .18s;}
  .stat-card:hover{transform:translateY(-2px);box-shadow:var(--shadow-lg);}
  .stat-icon{width:44px;height:44px;border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;}
  .stat-icon.green{background:#e8faf5;color:#00a87a;}.stat-icon.blue{background:#e8f0ff;color:#3a5fc8;}.stat-icon.red{background:#fff0f3;color:var(--accent);}.stat-icon.yellow{background:#fff8e8;color:#c88a00;}
  .stat-number{font-family:'Syne',sans-serif;font-weight:800;font-size:1.15rem;color:var(--primary);line-height:1.1;}
  .stat-label{font-size:.72rem;color:var(--text-muted);font-weight:500;text-transform:uppercase;letter-spacing:.05em;}
  .card-custom{background:var(--surface);border-radius:var(--radius);box-shadow:var(--shadow);border:1px solid var(--border);overflow:hidden;}
  .card-body{padding:1.5rem;}
  .filter-row{display:flex;gap:.75rem;margin-bottom:1.5rem;flex-wrap:wrap;align-items:center;}
  .search-wrap{position:relative;flex:1;min-width:180px;}
  .search-wrap i{position:absolute;left:.9rem;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.85rem;}
  .search-input{width:100%;padding:.58rem .9rem .58rem 2.3rem;border:1.5px solid var(--border);border-radius:var(--radius-sm);font-size:.91rem;background:var(--surface-2);outline:none;transition:border-color .2s;}
  .search-input:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(233,69,96,.1);background:#fff;}
  .select-wrap{position:relative;}
  .select-wrap i.chev{position:absolute;right:.8rem;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.75rem;pointer-events:none;}
  .custom-select{padding:.58rem 2.2rem .58rem .9rem;border:1.5px solid var(--border);border-radius:var(--radius-sm);font-size:.91rem;font-family:'DM Sans',sans-serif;background:var(--surface-2);appearance:none;cursor:pointer;outline:none;transition:border-color .2s;}
  .custom-select:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(233,69,96,.1);background:#fff;}
  .btn-search{background:var(--accent);color:#fff;border:none;border-radius:var(--radius-sm);padding:.58rem 1rem;cursor:pointer;font-weight:600;transition:background .2s;}
  .btn-search:hover{background:#c73652;}
  .btn-add{display:inline-flex;align-items:center;gap:.5rem;background:var(--accent);color:#fff;border:none;border-radius:var(--radius-sm);padding:.6rem 1.25rem;font-weight:600;font-size:.95rem;cursor:pointer;transition:background .2s,transform .15s;box-shadow:0 4px 14px rgba(233,69,96,.3);}
  .btn-add:hover{background:#c73652;transform:translateY(-1px);}
  .btn-reset{background:var(--surface-2);color:var(--text-muted);border:1.5px solid var(--border);border-radius:var(--radius-sm);padding:.58rem 1rem;cursor:pointer;font-weight:600;transition:all .2s;text-decoration:none;display:inline-flex;align-items:center;}
  .btn-reset:hover{border-color:var(--accent);color:var(--accent);}
  .data-table{width:100%;border-collapse:collapse;}
  .data-table thead th{font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--text-muted);padding:.7rem 1rem;border-bottom:2px solid var(--border);background:var(--surface-2);white-space:nowrap;}
  .data-table tbody tr{border-bottom:1px solid var(--border);transition:background .15s;}
  .data-table tbody tr:last-child{border-bottom:none;}
  .data-table tbody tr:hover{background:#fafafe;}
  .data-table td{padding:.8rem 1rem;font-size:.91rem;vertical-align:middle;}
  .ref-code{font-family:'Syne',monospace;font-weight:700;color:var(--text-muted);font-size:.82rem;}
  .fw-semibold{font-weight:600;}
  .badge{display:inline-block;padding:.25rem .65rem;border-radius:100px;font-size:.76rem;font-weight:600;}
  .badge-completed{background:#e8faf5;color:#00a87a;}.badge-pending{background:#fff8e8;color:#c88a00;}.badge-cancelled{background:#f0f0f8;color:var(--text-muted);}.badge-refunded{background:#e8f0ff;color:#3a5fc8;}
  .badge-cash{background:#e8faf5;color:#00a87a;}.badge-card{background:#e8f0ff;color:#3a5fc8;}.badge-transfer{background:#fff8e8;color:#c88a00;}.badge-mobile{background:#fff0f3;color:var(--accent);}
  .btn-icon{display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:var(--radius-sm);border:none;cursor:pointer;transition:background .18s;font-size:.82rem;}
  .btn-del{background:#fff0f3;color:var(--accent);}.btn-del:hover{background:#ffd5df;}
  .btn-pdf{background:#e8f0ff;color:#3a5fc8;text-decoration:none;}.btn-pdf:hover{background:#cddaff;}
  .pagination-wrap{display:flex;align-items:center;justify-content:center;gap:.4rem;padding-top:1.5rem;border-top:1px solid var(--border);margin-top:1rem;}
  .pg-btn{display:inline-flex;align-items:center;justify-content:center;min-width:36px;height:36px;padding:0 .55rem;border:1.5px solid var(--border);border-radius:var(--radius-sm);background:var(--surface);color:var(--text-main);font-size:.85rem;font-weight:500;cursor:pointer;text-decoration:none;transition:all .18s;user-select:none;}
  .pg-btn:hover:not(.pg-disabled):not(.pg-active){border-color:var(--accent);color:var(--accent);background:#fff5f7;transform:translateY(-1px);}
  .pg-btn.pg-active{background:var(--accent);border-color:var(--accent);color:#fff;font-weight:700;box-shadow:0 4px 14px rgba(233,69,96,.35);cursor:default;}
  .pg-btn.pg-disabled{opacity:.38;cursor:not-allowed;pointer-events:none;}
  .pg-arrow{gap:.3rem;font-weight:600;}.pg-arrow svg{width:15px;height:15px;stroke-width:2.5;flex-shrink:0;transition:transform .18s;}
  .pg-arrow.prev:hover:not(.pg-disabled) svg{transform:translateX(-3px);}.pg-arrow.next:hover:not(.pg-disabled) svg{transform:translateX(3px);}
  .empty-state{text-align:center;padding:3rem 1rem;color:var(--text-muted);}
  .empty-state i{font-size:2.5rem;margin-bottom:.75rem;opacity:.3;display:block;}
  .modal-content{border:none;border-radius:var(--radius);box-shadow:var(--shadow-lg);overflow:hidden;}
  .modal-header{background:var(--primary);color:#fff;padding:1.1rem 1.5rem;border:none;}
  .modal-header .modal-title{font-family:'Syne',sans-serif;font-weight:700;font-size:1.05rem;}
  .modal-header .btn-close{filter:invert(1) brightness(2);opacity:.7;}
  .modal-body{padding:1.5rem;}
  .modal-body label{font-size:.82rem;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:.3rem;display:block;}
  .modal-body .form-control,.modal-body .form-select{border:1.5px solid var(--border);border-radius:var(--radius-sm);padding:.58rem .9rem;font-family:'DM Sans',sans-serif;font-size:.91rem;background:var(--surface-2);width:100%;transition:border-color .2s;}
  .modal-body .form-control:focus,.modal-body .form-select:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(233,69,96,.1);background:#fff;outline:none;}
  .modal-body .form-select{appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' viewBox='0 0 24 24' stroke='%238888aa' stroke-width='2.5'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right .75rem center;background-size:1rem;padding-right:2.4rem;}
  .modal-footer{padding:1rem 1.5rem;border-top:1px solid var(--border);background:var(--surface-2);}
  .btn-cancel{background:var(--surface);border:1.5px solid var(--border);border-radius:var(--radius-sm);padding:.52rem 1.1rem;font-family:'DM Sans',sans-serif;font-weight:600;color:var(--text-muted);cursor:pointer;transition:all .18s;}
  .btn-cancel:hover{border-color:var(--accent);color:var(--accent);}
  .btn-submit{background:var(--accent);color:#fff;border:none;border-radius:var(--radius-sm);padding:.52rem 1.3rem;font-family:'DM Sans',sans-serif;font-weight:700;cursor:pointer;transition:background .18s;box-shadow:0 4px 14px rgba(233,69,96,.3);}
  .btn-submit:hover{background:#c73652;}
  .panier-table{width:100%;border-collapse:collapse;margin-top:.5rem;}
  .panier-table th{font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);padding:.45rem .6rem;border-bottom:2px solid var(--border);background:var(--surface-2);}
  .panier-table td{padding:.4rem .6rem;border-bottom:1px solid var(--border);font-size:.88rem;vertical-align:middle;}
  .panier-table tr:last-child td{border-bottom:none;}
  .btn-rm{background:#fff0f3;color:var(--accent);border:none;border-radius:6px;width:26px;height:26px;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;font-size:.75rem;}
  .btn-rm:hover{background:#ffd5df;}
  .total-box{background:var(--surface-2);border-radius:var(--radius-sm);padding:.85rem 1rem;margin-top:.75rem;display:flex;justify-content:space-between;align-items:center;}
  .total-box strong{font-family:'Syne',sans-serif;font-size:1.05rem;color:var(--primary);}
  .monnaie-box{background:#e8faf5;border-radius:var(--radius-sm);padding:.6rem 1rem;margin-top:.5rem;font-size:.9rem;color:#00a87a;font-weight:600;display:none;}
</style>

<div class="page-header">
  <h2><i class="fas fa-cash-register"></i> Ventes</h2>
  <button class="btn-add" data-bs-toggle="modal" data-bs-target="#modalNouvelleVente">
    <i class="fas fa-plus"></i> Nouvelle vente
  </button>
</div>

@if(session('success'))<div class="alert-custom alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>@endif
@if(session('error'))<div class="alert-custom alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>@endif

<div class="stats-grid">
  <div class="stat-card"><div class="stat-icon green"><i class="fas fa-coins"></i></div><div><div class="stat-number">{{ number_format($stats['total_jour'],2,',',' ') }} €</div><div class="stat-label">CA aujourd'hui</div></div></div>
  <div class="stat-card"><div class="stat-icon blue"><i class="fas fa-calendar-alt"></i></div><div><div class="stat-number">{{ number_format($stats['total_mois'],2,',',' ') }} €</div><div class="stat-label">CA ce mois</div></div></div>
  <div class="stat-card"><div class="stat-icon red"><i class="fas fa-receipt"></i></div><div><div class="stat-number">{{ $stats['nb_ventes_jour'] }}</div><div class="stat-label">Ventes du jour</div></div></div>
  <div class="stat-card"><div class="stat-icon yellow"><i class="fas fa-shopping-basket"></i></div><div><div class="stat-number">{{ number_format($stats['panier_moyen'],2,',',' ') }} €</div><div class="stat-label">Panier moyen</div></div></div>
</div>

<div class="card-custom">
  <div class="card-body">
    <form method="GET" action="{{ route('ventes.index') }}">
      <div class="filter-row">
        <div class="search-wrap"><i class="fas fa-search"></i><input type="search" name="search" class="search-input" placeholder="Référence…" value="{{ request('search') }}"></div>
        <div class="select-wrap">
          <select name="statut" class="custom-select">
            <option value="">Tous statuts</option>
            <option value="completed" {{ request('statut')==='completed'?'selected':'' }}>Complétée</option>
            <option value="pending"   {{ request('statut')==='pending'  ?'selected':'' }}>En attente</option>
            <option value="cancelled" {{ request('statut')==='cancelled'?'selected':'' }}>Annulée</option>
          </select>
          <i class="fas fa-chevron-down chev"></i>
        </div>
        <div class="select-wrap">
          <select name="mode_paiement" class="custom-select">
            <option value="">Tous modes</option>
            <option value="cash"     {{ request('mode_paiement')==='cash'    ?'selected':'' }}>Espèces</option>
            <option value="card"     {{ request('mode_paiement')==='card'    ?'selected':'' }}>Carte</option>
            <option value="transfer" {{ request('mode_paiement')==='transfer'?'selected':'' }}>Virement</option>
            <option value="mobile"   {{ request('mode_paiement')==='mobile'  ?'selected':'' }}>Mobile</option>
          </select>
          <i class="fas fa-chevron-down chev"></i>
        </div>
        <button type="submit" class="btn-search"><i class="fas fa-search"></i></button>
        @if(request()->hasAny(['search','statut','mode_paiement']))<a href="{{ route('ventes.index') }}" class="btn-reset"><i class="fas fa-times me-1"></i>Réinitialiser</a>@endif
      </div>
    </form>

    <table class="data-table">
      <thead>
        <tr>
          <th>Référence</th>
          <th>Produit</th>
          <th>Client</th>
          <th>Mode</th>
          <th>Sous-total</th>
          <th>Remise</th>
          <th>Total</th>
          <th>Monnaie</th>
          <th>Statut</th>
          <th>Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($ventes as $vente)
          @php $mL=['cash'=>'Espèces','card'=>'Carte','transfer'=>'Virement','mobile'=>'Mobile']; $sL=['completed'=>'Complétée','pending'=>'En attente','cancelled'=>'Annulée','refunded'=>'Remboursée']; @endphp
          <tr>
            <td><span class="ref-code">{{ $vente->reference }}</span></td>
            <td style="font-size:.82rem;color:var(--text-muted);max-width:160px;">
              {{ $vente->lignes->pluck('nom_produit')->join(', ') }}
            </td>
            <td class="fw-semibold">{{ $vente->client?->nom ?? 'Comptoir' }}</td>
            <td><span class="badge badge-{{ $vente->mode_paiement }}">{{ $mL[$vente->mode_paiement] ?? $vente->mode_paiement }}</span></td>
            <td style="color:var(--text-muted)">{{ number_format($vente->sous_total,2,',',' ') }} €</td>
            <td style="color:var(--accent)">-{{ number_format($vente->remise,2,',',' ') }} €</td>
            <td class="fw-semibold">{{ number_format($vente->total,2,',',' ') }} €</td>
            <td>{{ number_format($vente->monnaie_rendue,2,',',' ') }} €</td>
            <td><span class="badge badge-{{ $vente->statut }}">{{ $sL[$vente->statut] ?? $vente->statut }}</span></td>
            <td style="color:var(--text-muted);font-size:.82rem;">{{ $vente->cree_le?->format('d/m/Y H:i') }}</td>
            <td>
              {{-- Reçu PDF --}}
              <a href="{{ route('ventes.recu', $vente->id) }}"
                 class="btn-icon btn-pdf"
                 title="Télécharger le reçu PDF"
                 target="_blank">
                <i class="fas fa-file-pdf"></i>
              </a>
              {{-- Annuler (seulement si complétée) --}}
              @if($vente->statut==='completed')
                <form method="POST" action="{{ route('ventes.destroy',$vente->id) }}" style="display:inline" onsubmit="return confirm('Annuler cette vente ?')">
                  @csrf @method('DELETE')
                  <button class="btn-icon btn-del" title="Annuler"><i class="fas fa-ban"></i></button>
                </form>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="10"><div class="empty-state"><i class="fas fa-receipt"></i>Aucune vente enregistrée.</div></td></tr>
        @endforelse
      </tbody>
    </table>

    @if($ventes->hasPages())
      <nav class="pagination-wrap">
        <a href="{{ $ventes->previousPageUrl()??'#' }}" class="pg-btn pg-arrow prev {{ $ventes->onFirstPage()?'pg-disabled':'' }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="15 18 9 12 15 6"/></svg> Précédent
        </a>
        @foreach($ventes->getUrlRange(1,$ventes->lastPage()) as $page=>$url)
          <a href="{{ $url }}" class="pg-btn {{ $page==$ventes->currentPage()?'pg-active':'' }}">{{ $page }}</a>
        @endforeach
        <a href="{{ $ventes->nextPageUrl()??'#' }}" class="pg-btn pg-arrow next {{ !$ventes->hasMorePages()?'pg-disabled':'' }}">
          Suivant <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="9 18 15 12 9 6"/></svg>
        </a>
      </nav>
    @endif
  </div>
</div>

{{-- Modal Nouvelle Vente --}}
<div class="modal fade" id="modalNouvelleVente" tabindex="-1">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-cash-register me-2"></i>Nouvelle vente</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="{{ route('ventes.store') }}" id="formVente">
        @csrf
        <div class="modal-body">
          <div class="row g-4">
            <div class="col-md-5">
              <div class="mb-3">
                <label>Ajouter un produit</label>
                <select id="selectProduit" class="form-select">
                  <option value="">— Choisir un produit —</option>
                  @foreach($produits as $p)
                    <option value="{{ $p->id }}" data-nom="{{ $p->nom }}" data-ref="{{ $p->reference }}" data-prix="{{ $p->prix_vente }}" data-stock="{{ $p->quantite_stock }}" data-unite="{{ $p->unite }}">
                      {{ $p->nom }} ({{ $p->reference }}) — Stock: {{ $p->quantite_stock }}
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="row mb-3">
                <div class="col-6"><label>Quantité</label><input type="number" id="inputQte" class="form-control" min="1" value="1"></div>
                <div class="col-6"><label>Remise ligne (€)</label><input type="number" id="inputRemiseLigne" class="form-control" min="0" step="0.01" value="0"></div>
              </div>
              <button type="button" id="btnAjouter" class="btn-submit w-100"><i class="fas fa-plus me-1"></i>Ajouter au panier</button>
              <hr style="margin:1.25rem 0;">
              <div class="mb-3">
                <label>Client (optionnel)</label>
                <select name="client_id" class="form-select">
                  <option value="">Client comptoir</option>
                  @foreach($clients as $c)<option value="{{ $c->id }}">{{ $c->nom }}</option>@endforeach
                </select>
              </div>
              <div class="mb-3">
                <label>Mode de paiement *</label>
                <select name="mode_paiement" class="form-select" required>
                  <option value="cash">Espèces</option>
                  <option value="card">Carte bancaire</option>
                  <option value="transfer">Virement</option>
                  <option value="mobile">Mobile money</option>
                </select>
              </div>
              <div class="mb-3"><label>Remise globale (€)</label><input type="number" name="remise" id="inputRemiseGlobale" class="form-control" min="0" step="0.01" value="0"></div>
              <div class="mb-3"><label>Montant payé (€)</label><input type="number" name="montant_paye" id="inputMontantPaye" class="form-control" min="0" step="0.01" value="0" required></div>
              <div class="monnaie-box" id="monnaieBox"><i class="fas fa-coins me-1"></i>Monnaie à rendre : <span id="monnaieVal">0,00</span> €</div>
              <div class="mt-2"><label>Notes</label><textarea name="notes" class="form-control" rows="2" placeholder="Observations…"></textarea></div>
            </div>
            <div class="col-md-7">
              <label>Panier</label>
              <div id="panierVide" style="text-align:center;padding:2.5rem 1rem;color:var(--text-muted);"><i class="fas fa-shopping-basket" style="font-size:2rem;opacity:.2;display:block;margin-bottom:.5rem;"></i>Aucun article ajouté</div>
              <div id="panierWrap" style="display:none;">
                <table class="panier-table">
                  <thead><tr><th>Produit</th><th>Prix</th><th>Qté</th><th>Remise</th><th>Total</th><th></th></tr></thead>
                  <tbody id="panierBody"></tbody>
                </table>
                <div class="total-box"><span style="font-weight:600;color:var(--text-muted);">Total à payer</span><strong id="totalAffiche">0,00 €</strong></div>
              </div>
              <div id="lignesHidden"></div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn-cancel" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn-submit" id="btnValider" disabled><i class="fas fa-check me-1"></i>Valider la vente</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
let panier = [];
const fmt = n => parseFloat(n).toLocaleString('fr-FR',{minimumFractionDigits:2,maximumFractionDigits:2})+' €';

function renderPanier() {
  const tbody = document.getElementById('panierBody');
  const hidden = document.getElementById('lignesHidden');
  const remiseGlob = parseFloat(document.getElementById('inputRemiseGlobale').value)||0;
  tbody.innerHTML = ''; hidden.innerHTML = '';
  let sousTotal = 0;
  panier.forEach((item,i) => {
    const total = (item.prix*item.qte)-item.remise; sousTotal += total;
    tbody.innerHTML += `<tr>
      <td><strong style="font-size:.85rem">${item.nom}</strong><br><span style="color:var(--text-muted);font-size:.73rem">${item.ref}</span></td>
      <td>${fmt(item.prix)}</td><td>${item.qte} ${item.unite}</td><td>${fmt(item.remise)}</td>
      <td><strong>${fmt(total)}</strong></td>
      <td><button type="button" class="btn-rm" onclick="retirerLigne(${i})"><i class="fas fa-times"></i></button></td></tr>`;
    hidden.innerHTML += `<input type="hidden" name="lignes[${i}][produit_id]" value="${item.id}"><input type="hidden" name="lignes[${i}][quantite]" value="${item.qte}"><input type="hidden" name="lignes[${i}][remise]" value="${item.remise}">`;
  });
  const totalFinal = Math.max(0,sousTotal-remiseGlob);
  document.getElementById('totalAffiche').textContent = fmt(totalFinal);
  const vide = panier.length===0;
  document.getElementById('panierVide').style.display = vide?'block':'none';
  document.getElementById('panierWrap').style.display = vide?'none':'block';
  document.getElementById('btnValider').disabled = vide;
  const montantPaye = parseFloat(document.getElementById('inputMontantPaye').value)||0;
  const box = document.getElementById('monnaieBox');
  if(montantPaye>0&&!vide){box.style.display='flex';document.getElementById('monnaieVal').textContent=fmt(Math.max(0,montantPaye-totalFinal)).replace(' €','');}
  else box.style.display='none';
}
function retirerLigne(i){panier.splice(i,1);renderPanier();}
document.getElementById('btnAjouter').addEventListener('click',function(){
  const sel=document.getElementById('selectProduit');
  const opt=sel.options[sel.selectedIndex];
  if(!opt.value) return alert('Choisissez un produit.');
  const qte=parseInt(document.getElementById('inputQte').value)||1;
  const remise=parseFloat(document.getElementById('inputRemiseLigne').value)||0;
  if(qte>parseInt(opt.dataset.stock)) return alert('Stock insuffisant ('+opt.dataset.stock+' disponible).');
  const existing=panier.find(p=>p.id==opt.value);
  if(existing){existing.qte+=qte;existing.remise+=remise;}
  else panier.push({id:opt.value,nom:opt.dataset.nom,ref:opt.dataset.ref,prix:parseFloat(opt.dataset.prix),qte,remise,unite:opt.dataset.unite});
  renderPanier();
  sel.value='';document.getElementById('inputQte').value=1;document.getElementById('inputRemiseLigne').value=0;
});
document.getElementById('inputRemiseGlobale').addEventListener('input',renderPanier);
document.getElementById('inputMontantPaye').addEventListener('input',renderPanier);
</script>
@endsection