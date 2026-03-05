@extends('layouts.app')
@section('title', 'Paramètres')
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
  /* Layout */
  .settings-grid{display:grid;grid-template-columns:260px 1fr;gap:1.5rem;align-items:start;}
  @media(max-width:900px){.settings-grid{grid-template-columns:1fr;}}
  /* Profil card */
  .profile-card{background:var(--surface);border-radius:var(--radius);border:1px solid var(--border);box-shadow:var(--shadow);padding:2rem 1.5rem;text-align:center;}
  .avatar-lg{width:72px;height:72px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-weight:800;font-size:1.75rem;color:#fff;margin-bottom:1rem;}
  .avatar-admin{background:linear-gradient(135deg,#e94560,#c73652);}
  .avatar-manager{background:linear-gradient(135deg,#3a5fc8,#2a4ab8);}
  .avatar-cashier{background:linear-gradient(135deg,#00c896,#00a87a);}
  .avatar-default{background:linear-gradient(135deg,#8888aa,#666688);}
  .profile-name{font-family:'Syne',sans-serif;font-weight:800;font-size:1.05rem;color:var(--primary);margin-bottom:.25rem;}
  .profile-email{color:var(--text-muted);font-size:.85rem;margin-bottom:.75rem;}
  .badge-role{display:inline-block;padding:.28rem .75rem;border-radius:100px;font-size:.76rem;font-weight:700;}
  .badge-admin{background:#fff0f3;color:var(--accent);}
  .badge-manager{background:#e8f0ff;color:#3a5fc8;}
  .badge-cashier{background:#e8faf5;color:#00a87a;}
  /* Nav tabs */
  .settings-tabs{display:flex;flex-direction:column;gap:.25rem;margin-top:1.25rem;}
  .tab-link{display:flex;align-items:center;gap:.65rem;padding:.6rem .9rem;border-radius:var(--radius-sm);font-size:.9rem;font-weight:500;color:var(--text-muted);cursor:pointer;text-decoration:none;transition:all .18s;border:none;background:transparent;width:100%;text-align:left;}
  .tab-link i{width:16px;text-align:center;font-size:.85rem;}
  .tab-link:hover{background:var(--surface-2);color:var(--primary);}
  .tab-link.active{background:#fff0f3;color:var(--accent);font-weight:600;}
  .tab-link.active i{color:var(--accent);}
  /* Sections */
  .settings-section{display:none;}
  .settings-section.active{display:block;}
  /* Cards */
  .card-custom{background:var(--surface);border-radius:var(--radius);box-shadow:var(--shadow);border:1px solid var(--border);overflow:hidden;margin-bottom:1.25rem;}
  .card-head{padding:1rem 1.5rem;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:.6rem;}
  .card-head h5{font-family:'Syne',sans-serif;font-weight:700;font-size:1rem;margin:0;color:var(--primary);}
  .card-head i{color:var(--accent);font-size:.95rem;}
  .card-body{padding:1.5rem;}
  /* Form */
  .form-group{margin-bottom:1.1rem;}
  .form-group label{display:block;font-size:.82rem;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:.35rem;}
  .form-control,.form-select{border:1.5px solid var(--border);border-radius:var(--radius-sm);padding:.6rem .9rem;font-family:'DM Sans',sans-serif;font-size:.92rem;background:var(--surface-2);width:100%;transition:border-color .2s,box-shadow .2s;}
  .form-control:focus,.form-select:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(233,69,96,.1);background:#fff;outline:none;}
  .form-select{appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' viewBox='0 0 24 24' stroke='%238888aa' stroke-width='2.5'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right .75rem center;background-size:1rem;padding-right:2.4rem;}
  .form-row{display:grid;grid-template-columns:1fr 1fr;gap:1rem;}
  @media(max-width:600px){.form-row{grid-template-columns:1fr;}}
  .is-invalid{border-color:var(--accent)!important;}
  .invalid-feedback{color:var(--accent);font-size:.82rem;margin-top:.3rem;}
  /* Btn submit */
  .btn-submit{display:inline-flex;align-items:center;gap:.5rem;background:var(--accent);color:#fff;border:none;border-radius:var(--radius-sm);padding:.6rem 1.3rem;font-family:'DM Sans',sans-serif;font-weight:700;cursor:pointer;transition:background .18s;box-shadow:0 4px 14px rgba(233,69,96,.3);}
  .btn-submit:hover{background:#c73652;}
  /* Toggle switch */
  .toggle-row{display:flex;align-items:center;justify-content:space-between;padding:1rem 0;border-bottom:1px solid var(--border);}
  .toggle-row:last-child{border-bottom:none;padding-bottom:0;}
  .toggle-info strong{display:block;font-size:.92rem;font-weight:600;color:var(--text-main);}
  .toggle-info small{color:var(--text-muted);font-size:.82rem;}
  .toggle-switch{position:relative;display:inline-block;width:42px;height:24px;flex-shrink:0;}
  .toggle-switch input{opacity:0;width:0;height:0;}
  .slider{position:absolute;cursor:pointer;top:0;left:0;right:0;bottom:0;background:var(--border);transition:.3s;border-radius:24px;}
  .slider:before{position:absolute;content:"";height:18px;width:18px;left:3px;bottom:3px;background:white;transition:.3s;border-radius:50%;}
  input:checked+.slider{background:var(--accent);}
  input:checked+.slider:before{transform:translateX(18px);}
  /* Info row */
  .info-row{display:flex;align-items:center;justify-content:space-between;padding:.75rem 0;border-bottom:1px solid var(--border);}
  .info-row:last-child{border-bottom:none;}
  .info-lbl{font-size:.82rem;color:var(--text-muted);font-weight:500;}
  .info-val{font-size:.9rem;font-weight:600;color:var(--primary);}
  .badge-2fa-on{background:#e8faf5;color:#00a87a;padding:.22rem .65rem;border-radius:100px;font-size:.78rem;font-weight:700;}
  .badge-2fa-off{background:var(--surface-2);color:var(--text-muted);padding:.22rem .65rem;border-radius:100px;font-size:.78rem;font-weight:600;}
</style>

<div class="page-header">
  <h2><i class="fas fa-cog"></i> Paramètres</h2>
</div>

@if(session('success'))<div class="alert-custom alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>@endif
@if(session('error'))<div class="alert-custom alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>@endif

<div class="settings-grid">

  {{-- Sidebar profil --}}
  <div>
    <div class="profile-card">
      @php
        $slug = $user->role?->slug ?? 'default';
        $avatarClass = match($slug){ 'admin'=>'avatar-admin','manager'=>'avatar-manager','cashier'=>'avatar-cashier',default=>'avatar-default' };
        $initial = strtoupper(substr($user->name,0,1));
      @endphp
      <div class="avatar-lg {{ $avatarClass }}">{{ $initial }}</div>
      <div class="profile-name">{{ $user->name }}</div>
      <div class="profile-email">{{ $user->email }}</div>
      <span class="badge-role badge-{{ $slug }}">{{ $user->role?->name ?? 'Sans rôle' }}</span>

      <div class="settings-tabs">
        <button class="tab-link active" onclick="showTab('compte',this)"><i class="fas fa-user"></i> Mon compte</button>
        <button class="tab-link" onclick="showTab('securite',this)"><i class="fas fa-lock"></i> Sécurité</button>
        <button class="tab-link" onclick="showTab('infos',this)"><i class="fas fa-info-circle"></i> Informations</button>
      </div>
    </div>
  </div>

  {{-- Contenu --}}
  <div>

    {{-- Onglet Compte --}}
    <div id="tab-compte" class="settings-section active">
      <div class="card-custom">
        <div class="card-head"><i class="fas fa-user-edit"></i><h5>Modifier mon profil</h5></div>
        <div class="card-body">
          <form method="POST" action="{{ route('parametres.update') }}">
            @csrf
            <div class="form-row">
              <div class="form-group">
                <label>Nom complet *</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $user->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="form-group">
                <label>Adresse email *</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email', $user->email) }}" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            </div>
            <div class="form-group">
              <label>Numéro de téléphone</label>
              <input type="text" name="phone_number" class="form-control @error('phone_number') is-invalid @enderror"
                     value="{{ old('phone_number', $user->phone_number) }}" placeholder="+228 90 00 00 00">
              @error('phone_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Enregistrer</button>
          </form>
        </div>
      </div>
    </div>

    {{-- Onglet Sécurité --}}
    <div id="tab-securite" class="settings-section">
      <div class="card-custom">
        <div class="card-head"><i class="fas fa-key"></i><h5>Changer le mot de passe</h5></div>
        <div class="card-body">
          <form method="POST" action="{{ route('parametres.update') }}">
            @csrf
            <div class="form-group">
              <label>Mot de passe actuel *</label>
              <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
              @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-row">
              <div class="form-group">
                <label>Nouveau mot de passe *</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="form-group">
                <label>Confirmer *</label>
                <input type="password" name="password_confirmation" class="form-control" required>
              </div>
            </div>
            <button type="submit" class="btn-submit"><i class="fas fa-shield-alt"></i> Mettre à jour</button>
          </form>
        </div>
      </div>

      <div class="card-custom">
        <div class="card-head"><i class="fas fa-mobile-alt"></i><h5>Double authentification (2FA)</h5></div>
        <div class="card-body">
          <div class="toggle-row">
            <div class="toggle-info">
              <strong>Authentification à deux facteurs</strong>
              <small>Sécurisez votre compte avec un code envoyé par email ou SMS</small>
            </div>
            <label class="toggle-switch">
              <input type="checkbox" {{ $user->two_factor_enabled ? 'checked' : '' }} disabled>
              <span class="slider"></span>
            </label>
          </div>
          <div style="margin-top:1rem;padding:.8rem 1rem;background:var(--surface-2);border-radius:var(--radius-sm);font-size:.85rem;color:var(--text-muted);">
            <i class="fas fa-info-circle me-1"></i> La gestion du 2FA nécessite un module complémentaire.
          </div>
        </div>
      </div>
    </div>

    {{-- Onglet Informations --}}
    <div id="tab-infos" class="settings-section">
      <div class="card-custom">
        <div class="card-head"><i class="fas fa-id-card"></i><h5>Informations du compte</h5></div>
        <div class="card-body">
          <div class="info-row"><span class="info-lbl">ID utilisateur</span><span class="info-val">#{{ $user->id }}</span></div>
          <div class="info-row"><span class="info-lbl">Nom</span><span class="info-val">{{ $user->name }}</span></div>
          <div class="info-row"><span class="info-lbl">Email</span><span class="info-val">{{ $user->email }}</span></div>
          <div class="info-row"><span class="info-lbl">Téléphone</span><span class="info-val">{{ $user->phone_number ?? '—' }}</span></div>
          <div class="info-row"><span class="info-lbl">Rôle</span><span class="info-val">{{ $user->role?->name ?? 'Aucun' }}</span></div>
          <div class="info-row">
            <span class="info-lbl">Double authentification</span>
            @if($user->two_factor_enabled)
              <span class="badge-2fa-on"><i class="fas fa-check me-1"></i>Activée</span>
            @else
              <span class="badge-2fa-off">Désactivée</span>
            @endif
          </div>
          <div class="info-row"><span class="info-lbl">Inscrit le</span><span class="info-val">{{ $user->created_at?->format('d/m/Y à H:i') }}</span></div>
          <div class="info-row"><span class="info-lbl">Dernière modification</span><span class="info-val">{{ $user->updated_at?->format('d/m/Y à H:i') }}</span></div>
        </div>
      </div>
    </div>

  </div>
</div>

<script>
function showTab(name, el) {
  document.querySelectorAll('.settings-section').forEach(s=>s.classList.remove('active'));
  document.querySelectorAll('.tab-link').forEach(t=>t.classList.remove('active'));
  document.getElementById('tab-'+name).classList.add('active');
  el.classList.add('active');
}
// Rouvrir le bon onglet si erreurs de validation
@if($errors->has('current_password') || $errors->has('password'))
  document.addEventListener('DOMContentLoaded',()=>{
    showTab('securite', document.querySelectorAll('.tab-link')[1]);
  });
@endif
</script>
@endsection