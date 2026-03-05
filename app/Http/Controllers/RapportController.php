<?php

namespace App\Http\Controllers;

use App\Models\Vente;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RapportController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->input('periode', 'mois');
        $debut   = match($periode) {
            'jour'    => now()->startOfDay(),
            'semaine' => now()->startOfWeek(),
            'annee'   => now()->startOfYear(),
            default   => now()->startOfMonth(),
        };

        // ── Chiffre d'affaires & nb ventes ────────────────
        $ventesBase = Vente::where('statut', 'completed')
                           ->where('ventes.cree_le', '>=', $debut);

        $ventesStats = [
            'chiffre_affaires' => (clone $ventesBase)->sum('ventes.total'),
            'nb_ventes'        => (clone $ventesBase)->count(),
            'panier_moyen'     => (clone $ventesBase)->avg('ventes.total') ?? 0,

            // Bénéfice : jointure qualifiée pour éviter l'ambiguïté
            'benefice' => DB::table('ventes')
                ->join('lignes_vente', 'ventes.id', '=', 'lignes_vente.vente_id')
                ->join('produits',     'lignes_vente.produit_id', '=', 'produits.id')
                ->where('ventes.statut', 'completed')
                ->where('ventes.cree_le', '>=', $debut)
                ->selectRaw('SUM(lignes_vente.total - (produits.prix_achat * lignes_vente.quantite)) as benefice')
                ->value('benefice') ?? 0,
        ];

        // ── Top produits vendus ───────────────────────────
        $topProduits = DB::table('lignes_vente')
            ->join('ventes',   'lignes_vente.vente_id',   '=', 'ventes.id')
            ->join('produits', 'lignes_vente.produit_id', '=', 'produits.id')
            ->where('ventes.statut',  'completed')
            ->where('ventes.cree_le', '>=', $debut)
            ->select(
                'produits.nom',
                'produits.reference',
                DB::raw('SUM(lignes_vente.quantite) as qte_vendue'),
                DB::raw('SUM(lignes_vente.total)    as chiffre')
            )
            ->groupBy('produits.id', 'produits.nom', 'produits.reference')
            ->orderByDesc('qte_vendue')
            ->limit(10)
            ->get();

        // ── Ventes par mode de paiement ───────────────────
        $parModePaiement = Vente::where('statut', 'completed')
            ->where('ventes.cree_le', '>=', $debut)
            ->select(
                'mode_paiement',
                DB::raw('COUNT(*)       as nb'),
                DB::raw('SUM(ventes.total) as total')
            )
            ->groupBy('mode_paiement')
            ->get();

        // ── Évolution mensuelle (12 derniers mois) ────────
        $evolutionMensuelle = Vente::where('statut', 'completed')
            ->where('ventes.cree_le', '>=', now()->subMonths(11)->startOfMonth())
            ->select(
                DB::raw('MONTH(ventes.cree_le) as mois'),
                DB::raw('YEAR(ventes.cree_le)  as annee'),
                DB::raw('SUM(ventes.total)      as total'),
                DB::raw('COUNT(*)               as nb')
            )
            ->groupBy('annee', 'mois')
            ->orderBy('annee')
            ->orderBy('mois')
            ->get();

        // ── Stock critique ────────────────────────────────
        $stockCritique = Produit::whereColumn('quantite_stock', '<=', 'stock_minimum')
            ->with('categorie')
            ->orderBy('quantite_stock')
            ->limit(10)
            ->get();

        return view('rapports.index', compact(
            'ventesStats', 'topProduits', 'parModePaiement',
            'evolutionMensuelle', 'stockCritique', 'periode'
        ));
    }
}