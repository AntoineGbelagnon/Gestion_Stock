<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
  <title>Reçu {{ $vente->reference }}</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: DejaVu Sans, sans-serif;
      font-size: 11px;
      color: #1a1a2e;
      background: #fff;
    }

    .page {
      width: 100%;
      max-width: 740px;
      margin: 0 auto;
      padding: 28px 32px;
    }

    /* ── HEADER ── */
    .header {
      width: 100%;
      border-bottom: 3px solid #1a1a2e;
      padding-bottom: 10px;
      margin-bottom: 14px;
      display: table;
    }
    .header-left  { display: table-cell; width: 50%; vertical-align: top; }
    .header-right { display: table-cell; width: 50%; vertical-align: top; text-align: right; }

    .company-name { font-size: 20px; font-weight: 900; color: #1a1a2e; letter-spacing: -0.5px; }
    .company-name span { color: #e94560; }
    .company-info { font-size: 9px; color: #8888aa; margin-top: 3px; line-height: 1.7; }
    .receipt-title { font-size: 18px; font-weight: 900; color: #e94560; text-transform: uppercase; letter-spacing: 1px; }
    .receipt-sub { font-size: 9px; color: #8888aa; margin-top: 3px; }
    .receipt-sub strong { color: #1a1a2e; font-size: 11px; }

    /* ── BANDEAU ── */
    .info-band {
      width: 100%;
      background: #f7f7fb;
      margin-bottom: 14px;
      padding: 10px 14px;
      display: table;
    }
    .info-cell {
      display: table-cell;
      width: 33.33%;
      padding: 0 10px;
      vertical-align: top;
    }
    .info-cell:first-child { padding-left: 0; }
    .info-cell:last-child  { padding-right: 0; text-align: right; }
    .info-label { font-size: 8px; font-weight: 700; text-transform: uppercase; letter-spacing: .07em; color: #8888aa; margin-bottom: 2px; }
    .info-value { font-size: 12px; font-weight: 700; color: #1a1a2e; }
    .s-completed { color: #00a87a; }
    .s-cancelled { color: #e94560; }
    .s-pending   { color: #c88a00; }

    /* ── TITRE SECTION ── */
    .stitle {
      font-size: 8px; font-weight: 700; text-transform: uppercase;
      letter-spacing: .08em; color: #8888aa;
      border-bottom: 1px solid #e8e8f0;
      padding-bottom: 3px; margin-bottom: 6px;
    }

    /* ── TABLEAU ARTICLES ── */
    .items { width: 100%; border-collapse: collapse; margin-bottom: 16px; table-layout: fixed; }
    .items thead td {
      background: #1a1a2e; color: #fff;
      padding: 6px 8px; font-size: 8px;
      font-weight: 700; text-transform: uppercase; letter-spacing: .07em;
    }
    .items tbody tr { border-bottom: 1px solid #e8e8f0; }
    .items tbody tr.alt { background: #fafafe; }
    .items tbody td { padding: 5px 8px; font-size: 11px; vertical-align: middle; }
    .r { text-align: right; }
    .prod-name { font-weight: 600; }
    .dim { color: #8888aa; font-size: 9px; }

    /* ── BAS ── */
    .bottom { width: 100%; display: table; margin-bottom: 14px; }
    .col-pay { display: table-cell; width: 50%; padding-right: 20px; vertical-align: top; }
    .col-tot { display: table-cell; width: 50%; vertical-align: top; }

    /* Badge paiement */
    .pay-badge {
      display: inline-block;
      padding: 3px 10px; border-radius: 100px;
      font-size: 9px; font-weight: 700;
    }
    .pay-cash     { background: #e8faf5; color: #00a87a; }
    .pay-card     { background: #e8f0ff; color: #3a5fc8; }
    .pay-transfer { background: #fff8e8; color: #c88a00; }
    .pay-mobile   { background: #fff0f3; color: #e94560; }

    /* Totaux */
    .tots { width: 100%; border-collapse: collapse; }
    .tots td { padding: 2px 0; font-size: 11px; }
    .tots td.v { text-align: right; font-weight: 600; }
    .tots td.lbl { color: #444; }
    .tots .sep td { border-top: 2px solid #e8e8f0; padding-top: 5px; }
    .tots .big td { font-size: 14px; font-weight: 900; color: #e94560; }
    .tots .grn td { color: #00a87a; font-weight: 700; }
    .tots .grey td { color: #8888aa; font-size: 10px; }

    /* ── MERCI ── */
    .merci {
      text-align: center;
      border-top: 1px dashed #e8e8f0;
      padding-top: 12px; margin-top: 14px;
    }
    .merci .big { font-size: 14px; font-weight: 900; }
    .merci .sub { font-size: 9px; color: #8888aa; margin-top: 3px; }

    /* ── FOOTER ── */
    .footer {
      text-align: center;
      border-top: 1px solid #e8e8f0;
      padding-top: 8px; margin-top: 14px;
      font-size: 8px; color: #8888aa;
      word-break: break-word;
    }
    .red { color: #e94560; font-weight: 700; }
  </style>
</head>
<body>
<div class="page">

  {{-- HEADER --}}
  <div class="header">
    <div class="header-left">
      <div class="company-name">GESTION<span>STOCK</span></div>
      <div class="company-info">Système de gestion de stock<br>Lomé, Togo &nbsp;·&nbsp; +228 92 50 81 73</div>
      <div class="company-info">bellgbelagnon@gmail.com</div>
    </div>
    <div class="header-right">
      <div class="receipt-title">Reçu de Vente</div>
      <div class="receipt-sub">Réf. <strong>{{ $vente->reference }}</strong></div>
      <div class="receipt-sub">{{ $vente->cree_le?->format('d/m/Y à H:i') }}</div>
    </div>
  </div>

  {{-- BANDEAU --}}
  @php
    $sL = ['completed'=>'Complétée','pending'=>'En attente','cancelled'=>'Annulée','refunded'=>'Remboursée'];
    $sC = ['completed'=>'s-completed','cancelled'=>'s-cancelled','pending'=>'s-pending'];
  @endphp
  <div class="info-band">
    <div class="info-cell">
      <div class="info-label">Caissier</div>
      <div class="info-value">{{ $vente->utilisateur?->name ?? 'N/A' }}</div>
    </div>
    <div class="info-cell">
      <div class="info-label">Client</div>
      <div class="info-value">{{ $vente->client?->nom ?? 'Client comptoir' }}</div>
    </div>
    <div class="info-cell">
      <div class="info-label">Statut</div>
      <div class="info-value {{ $sC[$vente->statut] ?? '' }}">{{ $sL[$vente->statut] ?? $vente->statut }}</div>
    </div>
  </div>

  {{-- ARTICLES --}}
  <div class="stitle">Articles achetés</div>
  <table class="items" cellpadding="0" cellspacing="0">
    <thead>
      <tr>
        <td style="width:40%;">Désignation</td>
        <td style="width:20%;" class="r">Prix unit.</td>
        <td style="width:10%;" class="r">Qté</td>
        <td style="width:15%;" class="r">Remise</td>
        <td style="width:15%;" class="r">Total</td>
      </tr>
    </thead>
    <tbody>
      @forelse($vente->lignes as $i => $ligne)
      <tr class="{{ $i % 2 === 1 ? 'alt' : '' }}">
        <td><span class="prod-name">{{ $ligne->nom_produit }}</span></td>
        <td class="r">{{ number_format($ligne->prix_unitaire, 2, ',', ' ') }} €</td>
        <td class="r">{{ $ligne->quantite }}</td>
        <td class="r dim">{{ $ligne->remise > 0 ? '-'.number_format($ligne->remise,2,',',' ').' €' : '—' }}</td>
        <td class="r" style="font-weight:600;">{{ number_format($ligne->total, 2, ',', ' ') }} €</td>
      </tr>
      @empty
      <tr><td colspan="5" style="text-align:center;color:#8888aa;padding:10px;">Aucun article</td></tr>
      @endforelse
    </tbody>
  </table>

  {{-- BAS --}}
  @php
    $mL = ['cash'=>'Espèces','card'=>'Carte bancaire','transfer'=>'Virement','mobile'=>'Mobile money'];
    $mC = ['cash'=>'pay-cash','card'=>'pay-card','transfer'=>'pay-transfer','mobile'=>'pay-mobile'];
  @endphp
  <div class="bottom">
    <div class="col-pay">
      <div class="stitle">Mode de paiement</div>
      <div style="margin-top:5px;">
        <span class="pay-badge {{ $mC[$vente->mode_paiement] ?? 'pay-cash' }}">
          {{ $mL[$vente->mode_paiement] ?? $vente->mode_paiement }}
        </span>
      </div>
      @if($vente->notes)
      <div style="margin-top:10px;">
        <div class="stitle">Notes</div>
        <div style="font-size:10px;color:#8888aa;font-style:italic;margin-top:3px;">{{ $vente->notes }}</div>
      </div>
      @endif
    </div>
    <div class="col-tot">
      <table class="tots" cellpadding="0" cellspacing="0">
        <tr><td class="lbl">Sous-total</td><td class="v">{{ number_format($vente->sous_total,2,',',' ') }} €</td></tr>
        @if($vente->remise > 0)
        <tr><td class="lbl">Remise</td><td class="v" style="color:#e94560;">-{{ number_format($vente->remise,2,',',' ') }} €</td></tr>
        @endif
        @if($vente->taxe > 0)
        <tr><td class="lbl">Taxe</td><td class="v">{{ number_format($vente->taxe,2,',',' ') }} €</td></tr>
        @endif
        <tr class="sep big"><td class="lbl">TOTAL</td><td class="v">{{ number_format($vente->total,2,',',' ') }} €</td></tr>
        <tr class="grey"><td class="lbl">Montant payé</td><td class="v">{{ number_format($vente->montant_paye,2,',',' ') }} €</td></tr>
        @if($vente->monnaie_rendue > 0)
        <tr class="grn"><td class="lbl">Monnaie rendue</td><td class="v">{{ number_format($vente->monnaie_rendue,2,',',' ') }} €</td></tr>
        @endif
      </table>
    </div>
  </div>

  {{-- MERCI --}}
  <div class="merci">
    <div class="big">Merci pour votre achat !</div>
    <div class="sub">Conservez ce reçu comme preuve d'achat &nbsp;·&nbsp; Document généré le {{ now()->format('d/m/Y à H:i') }}</div>
  </div>

  {{-- FOOTER --}}
  <div class="footer">
    <span class="red">GESTIONSTOCK</span> &nbsp;·&nbsp;
    Reçu N° {{ $vente->reference }} &nbsp;·&nbsp;
    {{ $vente->cree_le?->format('d/m/Y') }} &nbsp;·&nbsp;
    Document généré automatiquement — ne requiert pas de signature
  </div>

</div>
</body>
</html>