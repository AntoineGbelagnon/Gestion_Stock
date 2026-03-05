<style>
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&family=Syne:wght@700;800&display=swap');

  .sidebar {
    background: #ffffff;
    min-height: 100vh;
    box-shadow: 2px 0 12px rgba(26,26,46,.07);
    border-right: 1px solid #e8e8f0;
    padding: 1.5rem 0;
    display: flex;
    flex-direction: column;
  }

  .sidebar-section {
    padding: 0 1rem .5rem;
    font-size: .7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .1em;
    color: #8888aa;
    margin-top: 1rem;
    font-family: 'DM Sans', sans-serif;
  }

  .sidebar .nav-link {
    display: flex;
    align-items: center;
    gap: .65rem;
    color: #555577;
    border-left: 3px solid transparent;
    border-radius: 0 8px 8px 0;
    margin: .1rem .75rem .1rem 0;
    padding: .6rem 1.1rem;
    font-size: .9rem;
    font-weight: 500;
    font-family: 'DM Sans', sans-serif;
    transition: all .18s;
    text-decoration: none;
  }

  .sidebar .nav-link i {
    width: 18px;
    text-align: center;
    font-size: .9rem;
    flex-shrink: 0;
    color: #8888aa;
    transition: color .18s;
  }

  .sidebar .nav-link:hover {
    background: #fff5f7;
    border-left-color: #e94560;
    color: #e94560;
  }
  .sidebar .nav-link:hover i { color: #e94560; }

  .sidebar .nav-link.active {
    background: #fff0f3;
    border-left-color: #e94560;
    color: #e94560;
    font-weight: 600;
  }
  .sidebar .nav-link.active i { color: #e94560; }

  .sidebar hr {
    border-color: #e8e8f0;
    margin: .75rem 1.25rem;
  }
</style>

<div class="col-md-3 col-lg-2 sidebar">
  <nav class="nav flex-column">

    {{-- ── Principal ── --}}
    <span class="sidebar-section">Principal</span>

    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
       href="{{ route('dashboard') }}">
      <i class="fas fa-chart-line"></i> Tableau de bord
    </a>

    @php $slug = auth()->user()->role?->slug; @endphp

    {{-- ── Inventaire (manager + admin) ── --}}
    @if(in_array($slug, ['manager', 'admin']))
      <span class="sidebar-section">Inventaire</span>

      <a class="nav-link {{ request()->routeIs('produits.*') ? 'active' : '' }}"
         href="{{ route('produits.index') }}">
        <i class="fas fa-box"></i> Produits
      </a>

      <a class="nav-link {{ request()->routeIs('fournisseurs.*') ? 'active' : '' }}"
         href="{{ route('fournisseurs.index') }}">
        <i class="fas fa-truck"></i> Fournisseurs
      </a>
    @endif

    {{-- ── Commerce (cashier + admin) ── --}}
    @if(in_array($slug, ['cashier', 'admin']))
      <span class="sidebar-section">Commerce</span>

      <a class="nav-link {{ request()->routeIs('ventes.*') ? 'active' : '' }}"
         href="{{ route('ventes.index') }}">
        <i class="fas fa-cash-register"></i> Ventes
      </a>

      <a class="nav-link {{ request()->routeIs('factures.*') ? 'active' : '' }}"
         href="{{ route('factures.index') }}">
        <i class="fas fa-file-invoice"></i> Factures
      </a>
    @endif

    {{-- ── Analyse (tous) ── --}}
    <span class="sidebar-section">Analyse</span>

    <a class="nav-link {{ request()->routeIs('rapports.*') ? 'active' : '' }}"
       href="{{ route('rapports.index') }}">
      <i class="fas fa-chart-bar"></i> Rapports
    </a>

    {{-- ── Administration (admin seulement) ── --}}
    @if($slug === 'admin')
      <span class="sidebar-section">Administration</span>

      <a class="nav-link {{ request()->routeIs('utilisateurs.*') ? 'active' : '' }}"
         href="{{ route('utilisateurs.index') }}">
        <i class="fas fa-users"></i> Utilisateurs
      </a>
    @endif

    {{-- ── Compte ── --}}
    <hr>

    <a class="nav-link {{ request()->routeIs('parametres.*') ? 'active' : '' }}"
       href="{{ route('parametres.index') }}">
      <i class="fas fa-cog"></i> Paramètres
    </a>

    <form method="POST" action="{{ route('logout') }}" style="margin:.1rem .75rem .1rem 0;">
      @csrf
      <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent"
              style="cursor:pointer;color:#e94560;">
        <i class="fas fa-sign-out-alt"></i> Déconnexion
      </button>
    </form>

  </nav>
</div>