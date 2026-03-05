<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use Illuminate\Http\Request;

class FactureController extends Controller
{
    public function index(Request $request)
    {
        $query = Facture::with(['client', 'vente'])->latest('cree_le');

        if ($search = $request->input('search')) {
            $query->where('numero', 'like', "%{$search}%");
        }
        if ($statut = $request->input('statut')) {
            $query->where('statut', $statut);
        }

        $factures = $query->paginate(10)->withQueryString();

        $stats = [
            'total_paid'    => Facture::where('statut', 'paid')->sum('total'),
            'total_pending' => Facture::whereIn('statut', ['draft', 'sent'])->sum('total'),
            'total_overdue' => Facture::where('statut', 'overdue')->sum('total'),
            'nb_factures'   => Facture::count(),
        ];

        return view('factures.index', compact('factures', 'stats'));
    }
}