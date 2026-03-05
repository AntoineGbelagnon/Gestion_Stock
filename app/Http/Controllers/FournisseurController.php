<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use Illuminate\Http\Request;

class FournisseurController extends Controller
{
    // ── Liste ──────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Fournisseur::withCount('produits');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('telephone', 'like', "%{$search}%")
                  ->orWhere('ville', 'like', "%{$search}%");
            });
        }

        $fournisseurs = $query->latest('cree_le')->paginate(10)->withQueryString();

        return view('fournisseurs.index', compact('fournisseurs'));
    }

    // ── Enregistrer ────────────────────────────────────────
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'       => 'required|string|max:255',
            'email'     => 'nullable|email|max:255|unique:fournisseurs,email',
            'telephone' => 'nullable|string|max:255',
            'adresse'   => 'nullable|string|max:255',
            'ville'     => 'nullable|string|max:255',
        ], [
            'nom.required'   => 'Le nom du fournisseur est obligatoire.',
            'email.email'    => 'Veuillez entrer un email valide.',
            'email.unique'   => 'Cet email est déjà utilisé par un autre fournisseur.',
        ]);

        Fournisseur::create($validated);

        return redirect()->route('fournisseurs.index')
                         ->with('success', 'Fournisseur ajouté avec succès.');
    }

    // ── Modifier ───────────────────────────────────────────
    public function update(Request $request, Fournisseur $fournisseur)
    {
        $validated = $request->validate([
            'nom'       => 'required|string|max:255',
            'email'     => 'nullable|email|max:255|unique:fournisseurs,email,' . $fournisseur->id,
            'telephone' => 'nullable|string|max:255',
            'adresse'   => 'nullable|string|max:255',
            'ville'     => 'nullable|string|max:255',
        ]);

        $fournisseur->update($validated);

        return redirect()->route('fournisseurs.index')
                         ->with('success', 'Fournisseur mis à jour avec succès.');
    }

    // ── Supprimer ──────────────────────────────────────────
    public function destroy(Fournisseur $fournisseur)
    {
        // Vérifier si le fournisseur a des produits liés
        if ($fournisseur->produits()->count() > 0) {
            return redirect()->route('fournisseurs.index')
                             ->with('error', 'Impossible de supprimer ce fournisseur : il a des produits associés.');
        }

        $fournisseur->delete();

        return redirect()->route('fournisseurs.index')
                         ->with('success', 'Fournisseur supprimé avec succès.');
    }
}