<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\Categorie;
use App\Models\Fournisseur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProduitController extends Controller
{
    // ── Génération automatique de référence ───────────────
    private function genererReference(?int $categorieId): string
    {
        // Préfixe selon la catégorie
        $categorie = $categorieId ? Categorie::find($categorieId) : null;
        $prefix = 'PRD';

        if ($categorie) {
            $slug = strtolower($categorie->identifiant ?? '');
            $prefix = match(true) {
                str_contains($slug, 'aliment') => 'ALI',
                str_contains($slug, 'hygiene') => 'HYG',
                str_contains($slug, 'electron') => 'ELC',
                str_contains($slug, 'bureau')   => 'BUR',
                default => strtoupper(substr($categorie->nom, 0, 3)),
            };
        }

        // Numéro séquentiel : max existant pour ce préfixe + 1
        $dernierNumero = Produit::withTrashed()
            ->where('reference', 'like', $prefix . '-%')
            ->orderByRaw('CAST(SUBSTRING_INDEX(reference, "-", -1) AS UNSIGNED) DESC')
            ->value('reference');

        if ($dernierNumero) {
            $numero = (int) explode('-', $dernierNumero)[1] + 1;
        } else {
            $numero = 1;
        }

        $reference = $prefix . '-' . str_pad($numero, 3, '0', STR_PAD_LEFT);

        // Sécurité : unicité garantie
        while (Produit::withTrashed()->where('reference', $reference)->exists()) {
            $numero++;
            $reference = $prefix . '-' . str_pad($numero, 3, '0', STR_PAD_LEFT);
        }

        return $reference;
    }

    // ── Liste ──────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Produit::with(['categorie', 'fournisseur']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('reference', 'like', "%{$search}%");
            });
        }

        if ($categorieId = $request->input('categorie_id')) {
            $query->where('categorie_id', $categorieId);
        }

        if ($request->input('stock') === 'low') {
            $query->whereColumn('quantite_stock', '<=', 'stock_minimum');
        } elseif ($request->input('stock') === 'out') {
            $query->where('quantite_stock', 0);
        }

        $produits     = $query->latest('cree_le')->paginate(10)->withQueryString();
        $categories   = Categorie::orderBy('nom')->get();
        $fournisseurs = Fournisseur::orderBy('nom')->get();

        return view('produits.index', compact('produits', 'categories', 'fournisseurs'));
    }

    // ── Aperçu référence (AJAX) ────────────────────────────
    public function previewReference(Request $request)
    {
        $reference = $this->genererReference($request->input('categorie_id'));
        return response()->json(['reference' => $reference]);
    }

    // ── Enregistrer ────────────────────────────────────────
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'            => 'required|string|max:255',
            'description'    => 'nullable|string',
            'categorie_id'   => 'nullable|exists:categories,id',
            'fournisseur_id' => 'nullable|exists:fournisseurs,id',
            'prix_achat'     => 'required|numeric|min:0',
            'prix_vente'     => 'required|numeric|min:0',
            'quantite_stock' => 'required|integer|min:0',
            'stock_minimum'  => 'required|integer|min:0',
            'unite'          => 'required|string|max:50',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'est_actif'      => 'boolean',
        ], [
            'nom.required'        => 'Le nom du produit est obligatoire.',
            'prix_achat.required' => 'Le prix d\'achat est obligatoire.',
            'prix_vente.required' => 'Le prix de vente est obligatoire.',
        ]);

        // Génération automatique de la référence
        $validated['reference'] = $this->genererReference($validated['categorie_id'] ?? null);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $validated['est_actif'] = $request->boolean('est_actif', true);

        Produit::create($validated);

        return redirect()->route('produits.index')
                         ->with('success', 'Produit ajouté avec succès (réf. ' . $validated['reference'] . ').');
    }

    // ── Modifier ───────────────────────────────────────────
    public function update(Request $request, Produit $produit)
    {
        $validated = $request->validate([
            'nom'            => 'required|string|max:255',
            'description'    => 'nullable|string',
            'categorie_id'   => 'nullable|exists:categories,id',
            'fournisseur_id' => 'nullable|exists:fournisseurs,id',
            'prix_achat'     => 'required|numeric|min:0',
            'prix_vente'     => 'required|numeric|min:0',
            'quantite_stock' => 'required|integer|min:0',
            'stock_minimum'  => 'required|integer|min:0',
            'unite'          => 'required|string|max:50',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'est_actif'      => 'boolean',
        ]);

        // La référence ne change pas lors d'une modification
        if ($request->hasFile('image')) {
            if ($produit->image) {
                Storage::disk('public')->delete($produit->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $validated['est_actif'] = $request->boolean('est_actif', true);

        $produit->update($validated);

        return redirect()->route('produits.index')
                         ->with('success', 'Produit mis à jour avec succès.');
    }

    // ── Supprimer ──────────────────────────────────────────
    public function destroy(Produit $produit)
    {
        if ($produit->image) {
            Storage::disk('public')->delete($produit->image);
        }

        $produit->delete();

        return redirect()->route('produits.index')
                         ->with('success', 'Produit supprimé avec succès.');
    }
}