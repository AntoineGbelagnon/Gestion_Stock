@extends('layouts.app')
@section('title', 'Factures')
@section('content')
<style>
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&family=Syne:wght@700;800&display=swap');
  :root{--primary:#1a1a2e;--accent:#e94560;--surface:#fff;--surface-2:#f7f7fb;--border:#e8e8f0;--text-main:#1a1a2e;--text-muted:#8888aa;--radius:14px;--radius-sm:8px;--shadow:0 4px 24px rgba(26,26,46,.07);}
  *{font-family:'DM Sans',sans-serif;box-sizing:border-box;}
  .page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;padding-bottom:1.25rem;border-bottom:2px solid var(--border);}
  .page-header h2{font-family:'Syne',sans-serif;font-weight:800;font-size:1.75rem;color:var(--primary);margin:0;}
  .page-header h2 i{color:var(--accent);margin-right:.5rem;}
  .stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.5rem;}
  @media(max-width:900px){.stats-grid{grid-template-columns:repeat(2,1fr);}}
  .stat-card{background:var(--surface);border-radius:var(--radius);border:1px solid var(--border);box-shadow:var(--shadow);padding:1.1rem 1.3rem;display:flex;align-items:center;gap:.9rem;transition:transform .18s;}
  .stat-card:hover{transform:translateY(-2px);}
  .stat-icon{width:44px;height:44px;border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;}
  .stat-icon.green{background:#e8faf5;color:#00a87a;}.stat-icon.yellow{background:#fff8e8;color:#c88a00;}.stat-icon.red{background:#fff0f3;color:var(--accent);}.stat-icon.blue{background:#e8f0ff;color:#3a5fc8;}
  .stat-number{font-family:'Syne',sans-serif;font-weight:800;font-size:1.15rem;color:var(--primary);line-height:1.1;}
  .stat-label{font-size:.72rem;color:var(--text-muted);font-weight:500;text-transform:uppercase;letter-spacing:.05em;}
  .card-custom{background:var(--surface);border-radius:var(--radius);box-shadow:var(--shadow);border:1px solid var(--border);overflow:hidden;}
  .card-body{padding:1.5rem;}
  .filter-row{display:flex;gap:.75rem;margin-bottom:1.5rem;flex-wrap:wrap;align-items:center;}
  .search-wrap{position:relative;flex:1;min-width:180px;}
  .search-wrap i.ico{position:absolute;left:.9rem;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.85rem;}
  .search-input{width:100%;padding:.58rem .9rem .58rem 2.3rem;border:1.5px solid var(--border);border-radius:var(--radius-sm);font-size:.91rem;background:var(--surface-2);outline:none;transition:border-color .2s;}
  .search-input:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(233,69,96,.1);background:#fff;}
  .select-wrap{position:relative;}
  .select-wrap i.chev{position:absolute;right:.8rem;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.75rem;pointer-events:none;}
  .custom-select{padding:.58rem 2.2rem .58rem .9rem;border:1.5px solid var(--border);border-radius:var(--radius-sm);font-size:.91rem;font-family:'DM Sans',sans-serif;background:var(--surface-2);appearance:none;cursor:pointer;outline:none;}
  .custom-select:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(233,69,96,.1);background:#fff;}
  .btn-search{background:var(--accent);color:#fff;border:none;border-radius:var(--radius-sm);padding:.58rem 1rem;cursor:pointer;font-weight:600;}
  .btn-search:hover{background:#c73652;}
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
  .badge-paid{background:#e8faf5;color:#00a87a;}.badge-draft{background:#f0f0f8;color:var(--text-muted);}.badge-sent{background:#e8f0ff;color:#3a5fc8;}.badge-overdue{background:#fff0f3;color:var(--accent);}.badge-cancelled{background:#f5f5f5;color:#aaa;}
  .empty-state{text-align:center;padding:3rem 1rem;color:var(--text-muted);}
  .empty-state i{font-size:2.5rem;margin-bottom:.75rem;opacity:.3;display:block;}
  .pagination-wrap{display:flex;align-items:center;justify-content:center;gap:.4rem;padding-top:1.5rem;border-top:1px solid var(--border);margin-top:1rem;}
  .pg-btn{display:inline-flex;align-items:center;justify-content:center;min-width:36px;height:36px;padding:0 .55rem;border:1.5px solid var(--border);border-radius:var(--radius-sm);background:var(--surface);color:var(--text-main);font-size:.85rem;font-weight:500;cursor:pointer;text-decoration:none;transition:all .18s;user-select:none;}
  .pg-btn:hover:not(.pg-disabled):not(.pg-active){border-color:var(--accent);color:var(--accent);background:#fff5f7;transform:translateY(-1px);}
  .pg-btn.pg-active{background:var(--accent);border-color:var(--accent);color:#fff;font-weight:700;cursor:default;}
  .pg-btn.pg-disabled{opacity:.38;cursor:not-allowed;pointer-events:none;}
  .pg-arrow{gap:.3rem;font-weight:600;}.pg-arrow svg{width:15px;height:15px;stroke-width:2.5;flex-shrink:0;transition:transform .18s;}
  .pg-arrow.prev:hover:not(.pg-disabled) svg{transform:translateX(-3px);}.pg-arrow.next:hover:not(.pg-disabled) svg{transform:translateX(3px);}
</style>

<div class="page-header">
  <h2><i class="fas fa-file-invoice"></i> Factures</h2>
</div>

<div class="stats-grid">
  <div class="stat-card"><div class="stat-icon green"><i class="fas fa-check-circle"></i></div><div><div class="stat-number">{{ number_format($stats['total_paid'],2,',',' ') }} €</div><div class="stat-label">Payées</div></div></div>
  <div class="stat-card"><div class="stat-icon yellow"><i class="fas fa-clock"></i></div><div><div class="stat-number">{{ number_format($stats['total_pending'],2,',',' ') }} €</div><div class="stat-label">En attente</div></div></div>
  <div class="stat-card"><div class="stat-icon red"><i class="fas fa-exclamation-circle"></i></div><div><div class="stat-number">{{ number_format($stats['total_overdue'],2,',',' ') }} €</div><div class="stat-label">En retard</div></div></div>
  <div class="stat-card"><div class="stat-icon blue"><i class="fas fa-file-invoice"></i></div><div><div class="stat-number">{{ $stats['nb_factures'] }}</div><div class="stat-label">Total factures</div></div></div>
</div>

<div class="card-custom">
  <div class="card-body">
    <form method="GET" action="{{ route('factures.index') }}">
      <div class="filter-row">
        <div class="search-wrap"><i class="fas fa-search ico"></i><input type="search" name="search" class="search-input" placeholder="N° de facture…" value="{{ request('search') }}"></div>
        <div class="select-wrap">
          <select name="statut" class="custom-select">
            <option value="">Tous statuts</option>
            <option value="draft"     {{ request('statut')==='draft'    ?'selected':'' }}>Brouillon</option>
            <option value="sent"      {{ request('statut')==='sent'     ?'selected':'' }}>Envoyée</option>
            <option value="paid"      {{ request('statut')==='paid'     ?'selected':'' }}>Payée</option>
            <option value="overdue"   {{ request('statut')==='overdue'  ?'selected':'' }}>En retard</option>
            <option value="cancelled" {{ request('statut')==='cancelled'?'selected':'' }}>Annulée</option>
          </select>
          <i class="fas fa-chevron-down chev"></i>
        </div>
        <button type="submit" class="btn-search"><i class="fas fa-search"></i></button>
        @if(request()->hasAny(['search','statut']))<a href="{{ route('factures.index') }}" class="btn-reset"><i class="fas fa-times me-1"></i>Réinitialiser</a>@endif
      </div>
    </form>

    <table class="data-table">
      <thead><tr><th>N° Facture</th><th>Client</th><th>Vente liée</th><th>Émission</th><th>Échéance</th><th>Total</th><th>Statut</th></tr></thead>
      <tbody>
        @forelse($factures as $facture)
          @php $sL=['draft'=>'Brouillon','sent'=>'Envoyée','paid'=>'Payée','overdue'=>'En retard','cancelled'=>'Annulée']; @endphp
          <tr>
            <td><span class="ref-code">{{ $facture->numero }}</span></td>
            <td class="fw-semibold">{{ $facture->client?->nom ?? '—' }}</td>
            <td><span class="ref-code" style="color:var(--accent)">{{ $facture->vente?->reference ?? '—' }}</span></td>
            <td style="color:var(--text-muted);font-size:.85rem;">{{ $facture->date_emission ? \Carbon\Carbon::parse($facture->date_emission)->format('d/m/Y') : '—' }}</td>
            <td style="color:var(--text-muted);font-size:.85rem;">{{ $facture->date_echeance ? \Carbon\Carbon::parse($facture->date_echeance)->format('d/m/Y') : '—' }}</td>
            <td class="fw-semibold">{{ number_format($facture->total,2,',',' ') }} €</td>
            <td><span class="badge badge-{{ $facture->statut }}">{{ $sL[$facture->statut] ?? $facture->statut }}</span></td>
          </tr>
        @empty
          <tr><td colspan="7"><div class="empty-state"><i class="fas fa-file-invoice"></i>Aucune facture enregistrée.</div></td></tr>
        @endforelse
      </tbody>
    </table>

    @if($factures->hasPages())
      <nav class="pagination-wrap">
        <a href="{{ $factures->previousPageUrl()??'#' }}" class="pg-btn pg-arrow prev {{ $factures->onFirstPage()?'pg-disabled':'' }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="15 18 9 12 15 6"/></svg> Précédent
        </a>
        @foreach($factures->getUrlRange(1,$factures->lastPage()) as $page=>$url)
          <a href="{{ $url }}" class="pg-btn {{ $page==$factures->currentPage()?'pg-active':'' }}">{{ $page }}</a>
        @endforeach
        <a href="{{ $factures->nextPageUrl()??'#' }}" class="pg-btn pg-arrow next {{ !$factures->hasMorePages()?'pg-disabled':'' }}">
          Suivant <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="9 18 15 12 9 6"/></svg>
        </a>
      </nav>
    @endif
  </div>
</div>
@endsection