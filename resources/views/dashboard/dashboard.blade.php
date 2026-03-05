@extends('layouts.app')

@section('title', 'Tableau de bord')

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
    --warning: #f7b731;
    --info: #4a90d9;
    --radius: 14px;
    --radius-sm: 8px;
    --shadow: 0 4px 24px rgba(26,26,46,.07);
    --shadow-lg: 0 12px 40px rgba(26,26,46,.13);
  }

  * { font-family: 'DM Sans', sans-serif; box-sizing: border-box; }

  /* ── Header ── */
  .dash-header { margin-bottom: 2rem; padding-bottom: 1.25rem; border-bottom: 2px solid var(--border); }
  .dash-header h2 { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 1.75rem; color: var(--primary); margin: 0 0 .2rem; letter-spacing: -.5px; }
  .dash-header h2 i { color: var(--accent); margin-right: .5rem; }
  .dash-header p  { color: var(--text-muted); margin: 0; font-size: .95rem; }
  .dash-header span { color: var(--primary); font-weight: 600; }

  /* ── Stat cards ── */
  .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.25rem; margin-bottom: 1.75rem; }
  @media (max-width: 992px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
  @media (max-width: 576px)  { .stats-grid { grid-template-columns: 1fr; } }

  .stat-card {
    background: var(--surface);
    border-radius: var(--radius);
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    padding: 1.4rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 1.1rem;
    transition: transform .18s, box-shadow .18s;
  }
  .stat-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-lg); }

  .stat-icon {
    width: 52px; height: 52px; border-radius: var(--radius-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem; flex-shrink: 0;
  }
  .stat-icon.blue    { background: #e8f0ff; color: #3a5fc8; }
  .stat-icon.red     { background: #fff0f3; color: var(--accent); }
  .stat-icon.green   { background: #e8faf5; color: #00a87a; }
  .stat-icon.yellow  { background: #fff8e8; color: #c88a00; }

  .stat-info { min-width: 0; }
  .stat-number { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 1.55rem; color: var(--primary); line-height: 1.1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .stat-label  { font-size: .82rem; color: var(--text-muted); font-weight: 500; margin-top: .2rem; text-transform: uppercase; letter-spacing: .05em; }

  /* ── Cards génériques ── */
  .card-custom { background: var(--surface); border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow); overflow: hidden; height: 100%; }
  .card-head {
    padding: 1rem 1.5rem;
    border-bottom: 1px solid var(--border);
    display: flex; align-items: center; justify-content: space-between;
  }
  .card-head h5 { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1rem; margin: 0; color: var(--primary); }
  .card-body-p { padding: 1.25rem 1.5rem; }

  /* ── Grille principale ── */
  .main-grid { display: grid; grid-template-columns: 1fr 340px; gap: 1.25rem; margin-bottom: 1.25rem; }
  @media (max-width: 992px) { .main-grid { grid-template-columns: 1fr; } }

  /* ── Recent sales list ── */
  .sale-item { display: flex; align-items: center; justify-content: space-between; padding: .65rem 0; border-bottom: 1px solid var(--border); }
  .sale-item:last-child { border-bottom: none; }
  .sale-date { font-size: .8rem; color: var(--text-muted); }
  .sale-amount { font-weight: 700; color: var(--primary); font-size: .95rem; }
  .sale-amount span { display: inline-block; padding: .2rem .6rem; background: #e8faf5; color: #00a87a; border-radius: 100px; font-size: .8rem; }

  .empty-state { text-align: center; padding: 2rem 1rem; color: var(--text-muted); }
  .empty-state i { font-size: 2rem; opacity: .3; margin-bottom: .5rem; }
  .empty-state p { margin: 0; font-size: .9rem; }

  /* ── Top products table ── */
  .data-table { width: 100%; border-collapse: collapse; }
  .data-table thead th { font-size: .78rem; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: var(--text-muted); padding: .75rem 1rem; border-bottom: 2px solid var(--border); background: var(--surface-2); white-space: nowrap; }
  .data-table tbody tr { border-bottom: 1px solid var(--border); transition: background .15s; }
  .data-table tbody tr:last-child { border-bottom: none; }
  .data-table tbody tr:hover { background: #fafafe; }
  .data-table td { padding: .8rem 1rem; font-size: .93rem; vertical-align: middle; }
  .rank-badge { display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; border-radius: 50%; font-size: .78rem; font-weight: 700; }
  .rank-1 { background: #fff8e8; color: #c88a00; }
  .rank-2 { background: #f0f0f8; color: #6666aa; }
  .rank-3 { background: #fff0f3; color: var(--accent); }
  .rank-n { background: var(--surface-2); color: var(--text-muted); }
  .fw-semibold { font-weight: 600; }
  .text-success-custom { color: #00a87a; font-weight: 600; }

  /* ── Badge stock faible ── */
  .badge-low { display: inline-block; padding: .25rem .65rem; border-radius: 100px; font-size: .78rem; font-weight: 600; background: #fff0f3; color: var(--accent); }

  /* ── Chart container ── */
  .chart-wrap { position: relative; padding: 1.25rem 1.5rem 1rem; }
</style>

{{-- ── Header ── --}}
<div class="dash-header">
  <h2><i class="fas fa-chart-line"></i> Tableau de bord</h2>
  <p>Bienvenue, <span>{{ auth()->user()->name }}</span> — {{ now()->translatedFormat('l d F Y') }}</p>
</div>

{{-- ── Stat cards ── --}}
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon blue"><i class="fas fa-box"></i></div>
    <div class="stat-info">
      <div class="stat-number">{{ $dashboardData['total_products'] ?? 0 }}</div>
      <div class="stat-label">Total produits</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon red"><i class="fas fa-exclamation-triangle"></i></div>
    <div class="stat-info">
      <div class="stat-number">{{ $dashboardData['low_stock_count'] ?? 0 }}</div>
      <div class="stat-label">Stock faible</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon green"><i class="fas fa-cash-register"></i></div>
    <div class="stat-info">
      <div class="stat-number">{{ number_format($dashboardData['total_sales_today'] ?? 0, 2, ',', ' ') }} €</div>
      <div class="stat-label">Ventes aujourd'hui</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon yellow"><i class="fas fa-coins"></i></div>
    <div class="stat-info">
      <div class="stat-number">{{ number_format($dashboardData['profit_today'] ?? 0, 2, ',', ' ') }} €</div>
      <div class="stat-label">Bénéfice du jour</div>
    </div>
  </div>
</div>

{{-- ── Graphique + Dernières ventes ── --}}
<div class="main-grid">

  {{-- Graphique --}}
  <div class="card-custom">
    <div class="card-head">
      <h5><i class="fas fa-chart-area me-2" style="color:var(--accent)"></i>Ventes mensuelles</h5>
      <span style="font-size:.82rem;color:var(--text-muted)">{{ now()->year }}</span>
    </div>
    <div class="chart-wrap">
      <canvas id="salesChart" height="90"></canvas>
    </div>
  </div>

  {{-- Dernières ventes --}}
  <div class="card-custom">
    <div class="card-head">
      <h5><i class="fas fa-receipt me-2" style="color:var(--accent)"></i>Dernières ventes</h5>
    </div>
    <div class="card-body-p">
      @if(empty($dashboardData['recent_sales']))
        <div class="empty-state">
          <i class="fas fa-receipt"></i>
          <p>Aucune vente enregistrée</p>
        </div>
      @else
        @foreach($dashboardData['recent_sales'] as $sale)
          <div class="sale-item">
            <div>
              <div class="fw-semibold" style="font-size:.92rem">{{ $sale['reference'] ?? '—' }}</div>
              <div class="sale-date">{{ $sale['date'] }}</div>
            </div>
            <div class="sale-amount">
              <span>{{ number_format($sale['amount'] ?? 0, 2, ',', ' ') }} €</span>
            </div>
          </div>
        @endforeach
      @endif
    </div>
  </div>

</div>

{{-- ── Produits les plus vendus ── --}}
<div class="card-custom">
  <div class="card-head">
    <h5><i class="fas fa-fire me-2" style="color:var(--accent)"></i>Produits les plus vendus</h5>
  </div>
  @if(empty($dashboardData['top_products']))
    <div class="card-body-p">
      <div class="empty-state">
        <i class="fas fa-box-open"></i>
        <p>Aucun produit vendu pour l'instant</p>
      </div>
    </div>
  @else
    <table class="data-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Produit</th>
          <th>Qté vendue</th>
          <th>Chiffre d'affaires</th>
        </tr>
      </thead>
      <tbody>
        @foreach($dashboardData['top_products'] as $i => $product)
          <tr>
            <td>
              <span class="rank-badge {{ $i === 0 ? 'rank-1' : ($i === 1 ? 'rank-2' : ($i === 2 ? 'rank-3' : 'rank-n')) }}">
                {{ $i + 1 }}
              </span>
            </td>
            <td class="fw-semibold">{{ $product['name'] ?? '—' }}</td>
            <td>{{ $product['quantity'] ?? 0 }}</td>
            <td class="text-success-custom">{{ number_format($product['revenue'] ?? 0, 2, ',', ' ') }} €</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @endif
</div>

@section('extra-js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
  const ctx = document.getElementById('salesChart').getContext('2d');

  // Dégradés
  const gradBlue = ctx.createLinearGradient(0, 0, 0, 300);
  gradBlue.addColorStop(0, 'rgba(233,69,96,.18)');
  gradBlue.addColorStop(1, 'rgba(233,69,96,.01)');

  const gradGreen = ctx.createLinearGradient(0, 0, 0, 300);
  gradGreen.addColorStop(0, 'rgba(0,200,150,.18)');
  gradGreen.addColorStop(1, 'rgba(0,200,150,.01)');

  new Chart(ctx, {
    type: 'line',
    data: {
      labels: ['Jan','Fév','Mar','Avr','Mai','Jun','Jul','Aoû','Sep','Oct','Nov','Déc'],
      datasets: [
        {
          label: "Chiffre d'affaires",
          data: [5000,6200,5800,7100,6800,8200,9100,8700,9200,8900,10200,11000],
          borderColor: '#e94560',
          backgroundColor: gradBlue,
          borderWidth: 2.5,
          fill: true,
          tension: 0.45,
          pointBackgroundColor: '#e94560',
          pointRadius: 4,
          pointHoverRadius: 6,
        },
        {
          label: 'Bénéfice',
          data: [1500,1800,1600,2100,1900,2500,2700,2500,2800,2600,3100,3400],
          borderColor: '#00c896',
          backgroundColor: gradGreen,
          borderWidth: 2.5,
          fill: true,
          tension: 0.45,
          pointBackgroundColor: '#00c896',
          pointRadius: 4,
          pointHoverRadius: 6,
        }
      ]
    },
    options: {
      responsive: true,
      interaction: { mode: 'index', intersect: false },
      plugins: {
        legend: {
          position: 'top',
          labels: {
            font: { family: 'DM Sans', size: 13 },
            usePointStyle: true,
            pointStyleWidth: 10,
            padding: 20,
          }
        },
        tooltip: {
          backgroundColor: '#1a1a2e',
          titleFont: { family: 'Syne', size: 13 },
          bodyFont:  { family: 'DM Sans', size: 12 },
          padding: 12,
          cornerRadius: 8,
          callbacks: {
            label: ctx => ' ' + ctx.dataset.label + ' : ' + ctx.parsed.y.toLocaleString('fr-FR') + ' €'
          }
        }
      },
      scales: {
        x: {
          grid: { display: false },
          ticks: { font: { family: 'DM Sans', size: 12 }, color: '#8888aa' }
        },
        y: {
          beginAtZero: true,
          grid: { color: '#e8e8f0', drawBorder: false },
          ticks: {
            font: { family: 'DM Sans', size: 12 },
            color: '#8888aa',
            callback: v => v.toLocaleString('fr-FR') + ' €'
          }
        }
      }
    }
  });
</script>
@endsection

@endsection