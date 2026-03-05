<?php

namespace App\Http\Controllers;

use App\Models\Vente;
use App\Models\Produit;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VenteController extends Controller
{
    public function index(Request $request)
    {
        $query = Vente::with(['client', 'lignes', 'utilisateur'])->latest('cree_le');

        if ($search = $request->input('search')) {
            $query->where('reference', 'like', "%{$search}%");
        }
        if ($statut = $request->input('statut')) {
            $query->where('statut', $statut);
        }
        if ($mode = $request->input('mode_paiement')) {
            $query->where('mode_paiement', $mode);
        }

        $ventes   = $query->paginate(10)->withQueryString();
        $produits = Produit::where('est_actif', true)->where('quantite_stock', '>', 0)->orderBy('nom')->get();
        $clients  = Client::orderBy('nom')->get();

        $stats = [
            'total_jour'     => Vente::whereDate('cree_le', today())->where('statut', 'completed')->sum('total'),
            'total_mois'     => Vente::whereMonth('cree_le', now()->month)->where('statut', 'completed')->sum('total'),
            'nb_ventes_jour' => Vente::whereDate('cree_le', today())->count(),
            'panier_moyen'   => Vente::where('statut', 'completed')->avg('total') ?? 0,
        ];

        return view('ventes.index', compact('ventes', 'produits', 'clients', 'stats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id'           => 'nullable|exists:clients,id',
            'mode_paiement'       => 'required|in:cash,card,transfer,mobile',
            'montant_paye'        => 'required|numeric|min:0',
            'remise'              => 'nullable|numeric|min:0',
            'notes'               => 'nullable|string',
            'lignes'              => 'required|array|min:1',
            'lignes.*.produit_id' => 'required|exists:produits,id',
            'lignes.*.quantite'   => 'required|integer|min:1',
            'lignes.*.remise'     => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated) {
            $sousTotal  = 0;
            $lignesData = [];

            foreach ($validated['lignes'] as $ligne) {
                $produit     = Produit::findOrFail($ligne['produit_id']);
                $remiseLigne = $ligne['remise'] ?? 0;
                $total       = ($produit->prix_vente * $ligne['quantite']) - $remiseLigne;
                $sousTotal  += $total;

                $lignesData[] = [
                    'produit_id'    => $produit->id,
                    'nom_produit'   => $produit->nom,
                    'prix_unitaire' => $produit->prix_vente,
                    'quantite'      => $ligne['quantite'],
                    'remise'        => $remiseLigne,
                    'total'         => $total,
                ];
                $produit->decrement('quantite_stock', $ligne['quantite']);
            }

            $remiseGlobale = $validated['remise'] ?? 0;
            $total         = $sousTotal - $remiseGlobale;
            $montantPaye   = $validated['montant_paye'];

            $vente = Vente::create([
                'reference'      => 'VNT-' . strtoupper(uniqid()),
                'utilisateur_id' => Auth::id(),
                'client_id'      => $validated['client_id'] ?? null,
                'sous_total'     => $sousTotal,
                'remise'         => $remiseGlobale,
                'taxe'           => 0,
                'total'          => $total,
                'montant_paye'   => $montantPaye,
                'monnaie_rendue' => max(0, $montantPaye - $total),
                'mode_paiement'  => $validated['mode_paiement'],
                'statut'         => 'completed',
                'notes'          => $validated['notes'] ?? null,
            ]);

            foreach ($lignesData as $ligne) {
                $vente->lignes()->create($ligne);
            }
        });

        return redirect()->route('ventes.index')->with('success', 'Vente enregistrée avec succès.');
    }

    public function recu($id)
    {
        $vente = Vente::with([
            'client',
            'utilisateur',
            'lignes.produit',
        ])->findOrFail($id);

        $pdf = app('dompdf.wrapper')
                ->loadView('ventes.recu', compact('vente'))
                ->setPaper('a4', 'portrait')
                ->setOptions([
                    'defaultFont'          => 'DejaVu Sans',
                    'isHtml5ParserEnabled' => true,
                    'isRemoteEnabled'      => false,
                    'dpi'                  => 96,
                    'defaultPaperSize'     => 'a4',
                    'defaultPaperOrientation' => 'portrait',
                    'enable_css_float'     => true,
                ]);

        $filename = 'recu-' . $vente->reference . '-' . $vente->cree_le?->format('Ymd') . '.pdf';

        return $pdf->download($filename);
    }

    public function destroy($id)
    {
        $vente = Vente::findOrFail($id);
        foreach ($vente->lignes as $ligne) {
            $ligne->produit?->increment('quantite_stock', $ligne->quantite);
        }
        $vente->update(['statut' => 'cancelled']);
        return redirect()->route('ventes.index')->with('success', 'Vente annulée.');
    }
}