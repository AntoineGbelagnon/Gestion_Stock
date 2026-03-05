@extends('layouts.app')
@section('title', 'Rapports')
@section('content')
<style>
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&family=Syne:wght@700;800&display=swap');
  :root{--primary:#1a1a2e;--accent:#e94560;--surface:#fff;--surface-2:#f7f7fb;--border:#e8e8f0;--text-main:#1a1a2e;--text-muted:#8888aa;--radius:14px;--radius-sm:8px;--shadow:0 4px 24px rgba(26,26,46,.07);}
  *{font-family:'DM Sans',sans-serif;box-sizing:border-box;}
  .page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;padding-bottom:1.25rem;border-bottom:2px solid var(--border);}
  .page-header h2{font-family:'Syne',sans-serif;font-weight:800;font-size:1.75rem;color:var(--primary);margin:0;}
  .page-header h2 i{color:var(--accent);margin-right:.5rem;}
  .periode-tabs{display:flex;gap:.5rem;flex-wrap:wrap;}
  .tab-btn{display:inline-flex;align-items:center;gap:.4rem;padding:.5rem 1.1rem;border-radius:var(--radius-sm);border:1.5px solid var(--border);background:var(--surface);color:var(--text-muted);font-weight:600;font-size:.88rem;text-decoration:none;transition:all .18s;}
  .tab-btn:hover{border-color:var(--accent);color:var(--accent);}
  .tab-btn.active{background:var(--accent);border-color:var(--accent);color:#fff;box-shadow:0 4px 14px rgba(233,69,96,.3);}
  .stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.5rem;}
  @media(max-width:900px){.stats-grid{grid-template-columns:repeat(2,1fr);}}
  .stat-card{background:var(--surface);border-radius:var(--radius);border:1px solid var(--border);box-shadow:var(--shadow);padding:1.1rem 1.3rem;display:flex;align-items:center;gap:.9rem;transition:transform .18s;}
  .stat-card:hover{transform:translateY(-2px);}
  .stat-icon{width:44px;height:44px;border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;}
  .stat-icon.green{background:#e8faf5;color:#00a87a;}.stat-icon.blue{background:#e8f0ff;color:#3a5fc8;}.stat-icon.red{background:#fff0f3;color:var(--accent);}.stat-icon.yellow{background:#fff8e8;color:#c88a00;}
  .stat-number{font-family:'Syne',sans-serif;font-weight:800;font-size:1.15rem;color:var(--primary);line-height:1.1;}
  .stat-label{font-size:.72rem;color:var(--text-muted);font-weight:500;text-transform:uppercase;letter-spacing:.05em;}
  .grid-2{display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;margin-bottom:1.25rem;}
  @media(max-width:900px){.grid-2{grid-template-columns:1fr;}}
  .card-custom{background:var(--surface);border-radius:var(--radius);box-shadow:var(--shadow);border:1px solid var(--border);overflow:hidden;margin-bottom:1.25rem;}
  .card-head{padding:1rem 1.5rem;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
  .card-head h5{font-family:'Syne',sans-serif;font-weight:700;font-size:1rem;margin:0;color:var(--primary);}
  .card-body{padding:1.25rem 1.5rem;}
  .data-table{width:100%;border-collapse:collapse;}
  .data-table thead th{font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--text-muted);padding:.7rem 1rem;border-bottom:2px solid var(--border);background:var(--surface-2);}
  .data-table tbody tr{border-bottom:1px solid var(--border);transition:background .15s;}
  .data-table tbody tr:last-child{border-bottom:none;}
  .data-table tbody tr:hover{background:#fafafe;}
  .data-table td{padding:.75rem 1rem;font-size:.91rem;vertical-align:middle;}
  .fw-semibold{font-weight:600;}.ref-code{font-family:'Syne',monospace;font-weight:700;color:var(--text-muted);font-size:.82rem;}
  .rank-badge{display:inline-flex;align-items:center;justify-content:center;width:24px;height:24px;border-radius:50%;font-size:.75rem;font-weight:700;}
  .rank-1{background:#fff8e8;color:#c88a00;}.rank-2{background:#f0f0f8;color:#6666aa;}.rank-3{background:#fff0f3;color:var(--accent);}.rank-n{background:var(--surface-2);color:var(--text-muted);}
  .text-success-custom{color:#00a87a;font-weight:600;}
  .badge-mode{display:inline-block;padding:.22rem .6rem;border-radius:100px;font-size:.75rem;font-weight:600;}
  .badge-cash{background:#e8faf5;color:#00a87a;}.badge-card{background:#e8f0ff;color:#3a5fc8;}.badge-transfer{background:#fff8e8;color:#c88a00;}.badge-mobile{background:#fff0f3;color:var(--accent);}
  .badge-stock-low{background:#fff8e8;color:#c88a00;}.badge-stock-out{background:#fff0f3;color:var(--accent);}
  .bar-wrap{width:100%;background:var(--surface-2);border-radius:100px;height:8px;overflow:hidden;}
  .bar-fill{height:100%;border-radius:100px;background:var(--accent);transition:width .4s;}
  .empty-state{text-align:center;padding:2.5rem 1rem;color:var(--text-muted);}
  .empty-state i{font-size:2rem;margin-bottom:.5rem;opacity:.3;display:block;}
</style>

<div class="page-header">
  <h2><i class="fas fa-chart-bar"></i> Rapports & Statistiques</h2>
  <div class="periode-tabs">
    @foreach(['jour'=>'Aujourd\'hui','semaine'=>'Cette semaine','mois'=>'Ce mois','annee'=>'Cette année'] as $key=>$label)
      <a href="{{ route('rapports.index',['periode'=>$key]) }}" class="tab-btn {{ $periode===$key?'active':'' }}">{{ $label }}</a>
    @endforeach
  </div>
</div>

{{-- Stats principales --}}
<div class="stats-grid">
  <div class="stat-card"><div class="stat-icon green"><i class="fas fa-chart-line"></i></div><div><div class="stat-number">{{ number_format($ventesStats['chiffre_affaires'],2,',',' ') }} €</div><div class="stat-label">Chiffre d'affaires</div></div></div>
  <div class="stat-card"><div class="stat-icon blue"><i class="fas fa-coins"></i></div><div><div class="stat-number">{{ number_format($ventesStats['benefice'],2,',',' ') }} €</div><div class="stat-label">Bénéfice estimé</div></div></div>
  <div class="stat-card"><div class="stat-icon red"><i class="fas fa-receipt"></i></div><div><div class="stat-number">{{ $ventesStats['nb_ventes'] }}</div><div class="stat-label">Ventes</div></div></div>
  <div class="stat-card"><div class="stat-icon yellow"><i class="fas fa-shopping-basket"></i></div><div><div class="stat-number">{{ number_format($ventesStats['panier_moyen'],2,',',' ') }} €</div><div class="stat-label">Panier moyen</div></div></div>
</div>

{{-- Graphique mensuel --}}
<div class="card-custom">
  <div class="card-head"><h5><i class="fas fa-chart-area me-2" style="color:var(--accent)"></i>Évolution mensuelle (12 derniers mois)</h5></div>
  <div class="card-body"><canvas id="chartMensuel" height="70"></canvas></div>
</div>

<div class="grid-2">
  {{-- Top produits --}}
  <div class="card-custom" style="margin-bottom:0">
    <div class="card-head"><h5><i class="fas fa-fire me-2" style="color:var(--accent)"></i>Top produits vendus</h5></div>
    @if($topProduits->isEmpty())
      <div class="card-body"><div class="empty-state"><i class="fas fa-box-open"></i>Aucune vente sur cette période.</div></div>
    @else
      @php $maxQte = $topProduits->max('qte_vendue') ?: 1; @endphp
      <table class="data-table">
        <thead><tr><th>#</th><th>Produit</th><th>Qté</th><th>CA</th><th style="width:100px">Part</th></tr></thead>
        <tbody>
          @foreach($topProduits as $i=>$p)
            <tr>
              <td><span class="rank-badge {{ $i==0?'rank-1':($i==1?'rank-2':($i==2?'rank-3':'rank-n')) }}">{{ $i+1 }}</span></td>
              <td><span class="fw-semibold" style="font-size:.88rem">{{ $p->nom }}</span><br><span class="ref-code">{{ $p->reference }}</span></td>
              <td>{{ $p->qte_vendue }}</td>
              <td class="text-success-custom">{{ number_format($p->chiffre,2,',',' ') }} €</td>
              <td><div class="bar-wrap"><div class="bar-fill" style="width:{{ round(($p->qte_vendue/$maxQte)*100) }}%"></div></div></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @endif
  </div>

  {{-- Mode de paiement + Stock critique --}}
  <div style="display:flex;flex-direction:column;gap:1.25rem;">
    <div class="card-custom" style="margin-bottom:0">
      <div class="card-head"><h5><i class="fas fa-credit-card me-2" style="color:var(--accent)"></i>Ventes par mode de paiement</h5></div>
      @if($parModePaiement->isEmpty())
        <div class="card-body"><div class="empty-state"><i class="fas fa-credit-card"></i>Aucune donnée.</div></div>
      @else
        @php $mL=['cash'=>'Espèces','card'=>'Carte','transfer'=>'Virement','mobile'=>'Mobile']; @endphp
        <table class="data-table">
          <thead><tr><th>Mode</th><th>Ventes</th><th>Total</th></tr></thead>
          <tbody>
            @foreach($parModePaiement as $m)
              <tr>
                <td><span class="badge-mode badge-{{ $m->mode_paiement }}">{{ $mL[$m->mode_paiement]??$m->mode_paiement }}</span></td>
                <td>{{ $m->nb }}</td>
                <td class="fw-semibold">{{ number_format($m->total,2,',',' ') }} €</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @endif
    </div>

    <div class="card-custom" style="margin-bottom:0">
      <div class="card-head"><h5><i class="fas fa-exclamation-triangle me-2" style="color:#c88a00"></i>Stock critique</h5></div>
      @if($stockCritique->isEmpty())
        <div class="card-body"><div class="empty-state"><i class="fas fa-box"></i>Tous les stocks sont OK.</div></div>
      @else
        <table class="data-table">
          <thead><tr><th>Produit</th><th>Stock</th><th>Minimum</th><th>État</th></tr></thead>
          <tbody>
            @foreach($stockCritique as $p)
              <tr>
                <td><span class="fw-semibold" style="font-size:.88rem">{{ $p->nom }}</span></td>
                <td class="fw-semibold">{{ $p->quantite_stock }}</td>
                <td style="color:var(--text-muted)">{{ $p->stock_minimum }}</td>
                <td>
                  @if($p->quantite_stock==0)
                    <span class="badge-mode badge-stock-out">Rupture</span>
                  @else
                    <span class="badge-mode badge-stock-low">Stock faible</span>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @endif
    </div>
  </div>
</div>

@section('extra-js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
const moisNoms = ['Jan','Fév','Mar','Avr','Mai','Jun','Jul','Aoû','Sep','Oct','Nov','Déc'];
const data = @json($evolutionMensuelle);
const labels = data.map(d => moisNoms[d.mois-1]+' '+d.annee);
const totaux = data.map(d => parseFloat(d.total)||0);

const ctx = document.getElementById('chartMensuel').getContext('2d');
const grad = ctx.createLinearGradient(0,0,0,200);
grad.addColorStop(0,'rgba(233,69,96,.2)');
grad.addColorStop(1,'rgba(233,69,96,.01)');

new Chart(ctx,{
  type:'line',
  data:{labels,datasets:[{
    label:"Chiffre d'affaires",data:totaux,
    borderColor:'#e94560',backgroundColor:grad,borderWidth:2.5,fill:true,tension:.45,
    pointBackgroundColor:'#e94560',pointRadius:4,pointHoverRadius:6
  }]},
  options:{
    responsive:true,
    plugins:{
      legend:{display:false},
      tooltip:{backgroundColor:'#1a1a2e',titleFont:{family:'Syne',size:12},bodyFont:{family:'DM Sans',size:12},padding:10,cornerRadius:8,callbacks:{label:c=>' '+c.parsed.y.toLocaleString('fr-FR')+' €'}}
    },
    scales:{
      x:{grid:{display:false},ticks:{font:{family:'DM Sans',size:11},color:'#8888aa'}},
      y:{beginAtZero:true,grid:{color:'#e8e8f0'},ticks:{font:{family:'DM Sans',size:11},color:'#8888aa',callback:v=>v.toLocaleString('fr-FR')+' €'}}
    }
  }
});
</script>
@endsection
@endsection