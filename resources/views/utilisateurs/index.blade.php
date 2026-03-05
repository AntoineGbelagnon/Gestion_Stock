@extends('layouts.app')
@section('title', 'Utilisateurs')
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
  .btn-add{display:inline-flex;align-items:center;gap:.5rem;background:var(--accent);color:#fff;border:none;border-radius:var(--radius-sm);padding:.6rem 1.25rem;font-weight:600;font-size:.95rem;cursor:pointer;transition:background .2s,transform .15s;box-shadow:0 4px 14px rgba(233,69,96,.3);}
  .btn-add:hover{background:#c73652;transform:translateY(-1px);}
  .card-custom{background:var(--surface);border-radius:var(--radius);box-shadow:var(--shadow);border:1px solid var(--border);overflow:hidden;}
  .card-body{padding:1.5rem;}
  .data-table{width:100%;border-collapse:collapse;}
  .data-table thead th{font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--text-muted);padding:.7rem 1rem;border-bottom:2px solid var(--border);background:var(--surface-2);white-space:nowrap;}
  .data-table tbody tr{border-bottom:1px solid var(--border);transition:background .15s;}
  .data-table tbody tr:last-child{border-bottom:none;}
  .data-table tbody tr:hover{background:#fafafe;}
  .data-table td{padding:.85rem 1rem;font-size:.91rem;vertical-align:middle;}
  .fw-semibold{font-weight:600;}
  /* Avatar */
  .avatar{width:36px;height:36px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-weight:800;font-size:.9rem;color:#fff;flex-shrink:0;}
  .avatar-admin{background:linear-gradient(135deg,#e94560,#c73652);}
  .avatar-manager{background:linear-gradient(135deg,#3a5fc8,#2a4ab8);}
  .avatar-cashier{background:linear-gradient(135deg,#00c896,#00a87a);}
  .avatar-default{background:linear-gradient(135deg,#8888aa,#666688);}
  /* Role badges */
  .badge-role{display:inline-block;padding:.28rem .75rem;border-radius:100px;font-size:.76rem;font-weight:700;}
  .badge-admin{background:#fff0f3;color:var(--accent);}
  .badge-manager{background:#e8f0ff;color:#3a5fc8;}
  .badge-cashier{background:#e8faf5;color:#00a87a;}
  /* Actions */
  .btn-icon{display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:var(--radius-sm);border:none;cursor:pointer;transition:background .18s;font-size:.82rem;}
  .btn-del{background:#fff0f3;color:var(--accent);}.btn-del:hover{background:#ffd5df;}
  /* Self tag */
  .tag-self{display:inline-block;padding:.2rem .55rem;background:var(--surface-2);color:var(--text-muted);border-radius:100px;font-size:.72rem;font-weight:600;margin-left:.4rem;}
  /* Pagination */
  .pagination-wrap{display:flex;align-items:center;justify-content:center;gap:.4rem;padding-top:1.5rem;border-top:1px solid var(--border);margin-top:1rem;}
  .pg-btn{display:inline-flex;align-items:center;justify-content:center;min-width:36px;height:36px;padding:0 .55rem;border:1.5px solid var(--border);border-radius:var(--radius-sm);background:var(--surface);color:var(--text-main);font-size:.85rem;font-weight:500;cursor:pointer;text-decoration:none;transition:all .18s;user-select:none;}
  .pg-btn:hover:not(.pg-disabled):not(.pg-active){border-color:var(--accent);color:var(--accent);background:#fff5f7;transform:translateY(-1px);}
  .pg-btn.pg-active{background:var(--accent);border-color:var(--accent);color:#fff;font-weight:700;cursor:default;}
  .pg-btn.pg-disabled{opacity:.38;cursor:not-allowed;pointer-events:none;}
  .pg-arrow{gap:.3rem;font-weight:600;}.pg-arrow svg{width:15px;height:15px;stroke-width:2.5;flex-shrink:0;transition:transform .18s;}
  .pg-arrow.prev:hover:not(.pg-disabled) svg{transform:translateX(-3px);}.pg-arrow.next:hover:not(.pg-disabled) svg{transform:translateX(3px);}
  .empty-state{text-align:center;padding:3rem 1rem;color:var(--text-muted);}
  .empty-state i{font-size:2.5rem;margin-bottom:.75rem;opacity:.3;display:block;}
  /* Modal */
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
  .is-invalid{border-color:var(--accent)!important;}
  .invalid-feedback{color:var(--accent);font-size:.82rem;margin-top:.3rem;}
  /* Stat mini */
  .users-stats{display:flex;gap:1rem;margin-bottom:1.5rem;}
  .mini-stat{background:var(--surface);border-radius:var(--radius-sm);border:1px solid var(--border);padding:.75rem 1.1rem;display:flex;align-items:center;gap:.7rem;flex:1;box-shadow:var(--shadow);}
  .mini-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0;}
  .dot-admin{background:var(--accent);}.dot-manager{background:#3a5fc8;}.dot-cashier{background:#00c896;}
  .mini-num{font-family:'Syne',sans-serif;font-weight:800;font-size:1.1rem;color:var(--primary);}
  .mini-lbl{font-size:.75rem;color:var(--text-muted);font-weight:500;}
</style>

<div class="page-header">
  <h2><i class="fas fa-users"></i> Utilisateurs</h2>
  <button class="btn-add" data-bs-toggle="modal" data-bs-target="#modalNouvelUtilisateur">
    <i class="fas fa-user-plus"></i> Nouvel utilisateur
  </button>
</div>

@if(session('success'))<div class="alert-custom alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>@endif
@if(session('error'))<div class="alert-custom alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>@endif

{{-- Mini stats --}}
<div class="users-stats">
  <div class="mini-stat"><div class="mini-dot dot-admin"></div><div><div class="mini-num">{{ $utilisateurs->where('role.slug','admin')->count() }}</div><div class="mini-lbl">Administrateurs</div></div></div>
  <div class="mini-stat"><div class="mini-dot dot-manager"></div><div><div class="mini-num">{{ $utilisateurs->where('role.slug','manager')->count() }}</div><div class="mini-lbl">Gestionnaires</div></div></div>
  <div class="mini-stat"><div class="mini-dot dot-cashier"></div><div><div class="mini-num">{{ $utilisateurs->where('role.slug','cashier')->count() }}</div><div class="mini-lbl">Caissiers</div></div></div>
  <div class="mini-stat" style="border-left:3px solid var(--accent);"><div><div class="mini-num">{{ $utilisateurs->total() }}</div><div class="mini-lbl">Total utilisateurs</div></div></div>
</div>

<div class="card-custom">
  <div class="card-body">
    <table class="data-table">
      <thead>
        <tr>
          <th>Utilisateur</th>
          <th>Email</th>
          <th>Téléphone</th>
          <th>Rôle</th>
          <th>2FA</th>
          <th>Inscrit le</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($utilisateurs as $user)
          @php
            $slug  = $user->role?->slug ?? 'default';
            $avatarClass = match($slug) { 'admin'=>'avatar-admin','manager'=>'avatar-manager','cashier'=>'avatar-cashier',default=>'avatar-default' };
            $initial = strtoupper(substr($user->name,0,1));
          @endphp
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:.75rem;">
                <div class="avatar {{ $avatarClass }}">{{ $initial }}</div>
                <div>
                  <div class="fw-semibold">
                    {{ $user->name }}
                    @if($user->id === auth()->id())<span class="tag-self">Vous</span>@endif
                  </div>
                </div>
              </div>
            </td>
            <td style="color:var(--text-muted)">{{ $user->email }}</td>
            <td style="color:var(--text-muted)">{{ $user->phone_number ?? '—' }}</td>
            <td>
              <span class="badge-role badge-{{ $slug }}">
                {{ $user->role?->name ?? 'Sans rôle' }}
              </span>
            </td>
            <td>
              @if($user->two_factor_enabled)
                <span style="color:#00a87a;font-size:.82rem;font-weight:600;"><i class="fas fa-shield-alt me-1"></i>Activé</span>
              @else
                <span style="color:var(--text-muted);font-size:.82rem;">—</span>
              @endif
            </td>
            <td style="color:var(--text-muted);font-size:.83rem;">{{ $user->created_at?->format('d/m/Y') }}</td>
            <td>
              @if($user->id !== auth()->id() && $slug !== 'admin')
                <form method="POST" action="{{ route('utilisateurs.destroy', $user->id) }}"
                      style="display:inline" onsubmit="return confirm('Supprimer cet utilisateur ?')">
                  @csrf @method('DELETE')
                  <button class="btn-icon btn-del" title="Supprimer"><i class="fas fa-trash"></i></button>
                </form>
              @else
                <span style="color:var(--text-muted);font-size:.82rem;">—</span>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="7"><div class="empty-state"><i class="fas fa-users"></i>Aucun utilisateur trouvé.</div></td></tr>
        @endforelse
      </tbody>
    </table>

    @if($utilisateurs->hasPages())
      <nav class="pagination-wrap">
        <a href="{{ $utilisateurs->previousPageUrl()??'#' }}" class="pg-btn pg-arrow prev {{ $utilisateurs->onFirstPage()?'pg-disabled':'' }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="15 18 9 12 15 6"/></svg> Précédent
        </a>
        @foreach($utilisateurs->getUrlRange(1,$utilisateurs->lastPage()) as $page=>$url)
          <a href="{{ $url }}" class="pg-btn {{ $page==$utilisateurs->currentPage()?'pg-active':'' }}">{{ $page }}</a>
        @endforeach
        <a href="{{ $utilisateurs->nextPageUrl()??'#' }}" class="pg-btn pg-arrow next {{ !$utilisateurs->hasMorePages()?'pg-disabled':'' }}">
          Suivant <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="9 18 15 12 9 6"/></svg>
        </a>
      </nav>
    @endif
  </div>
</div>

{{-- Modal Nouvel utilisateur --}}
<div class="modal fade" id="modalNouvelUtilisateur" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i>Nouvel utilisateur</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="{{ route('utilisateurs.store') }}">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label>Nom complet *</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}" placeholder="Jean Dupont" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label>Adresse email *</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" placeholder="jean@exemple.com" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label>Téléphone</label>
            <input type="text" name="phone_number" class="form-control @error('phone_number') is-invalid @enderror"
                   value="{{ old('phone_number') }}" placeholder="+228 90 00 00 00">
            @error('phone_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label>Rôle *</label>
            <select name="role_id" class="form-select @error('role_id') is-invalid @enderror" required>
              <option value="">— Choisir un rôle —</option>
              @foreach($roles as $role)
                <option value="{{ $role->id }}" {{ old('role_id')==$role->id?'selected':'' }}>{{ $role->name }}</option>
              @endforeach
            </select>
            @error('role_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label>Mot de passe *</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                   placeholder="Minimum 8 caractères" required>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn-cancel" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn-submit"><i class="fas fa-user-plus me-1"></i>Créer l'utilisateur</button>
        </div>
      </form>
    </div>
  </div>
</div>

@if($errors->any())
<script>
  document.addEventListener('DOMContentLoaded',function(){
    new bootstrap.Modal(document.getElementById('modalNouvelUtilisateur')).show();
  });
</script>
@endif
@endsection