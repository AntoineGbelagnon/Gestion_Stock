<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Produit extends Model
{
    use SoftDeletes;

    protected $table = 'produits';

    protected $fillable = [
        'nom',
        'reference',
        'description',
        'categorie_id',
        'fournisseur_id',
        'prix_achat',
        'prix_vente',
        'quantite_stock',
        'stock_minimum',
        'unite',
        'image',
        'est_actif',
    ];

    protected $casts = [
        'est_actif'     => 'boolean',
        'prix_achat'    => 'decimal:2',
        'prix_vente'    => 'decimal:2',
        'quantite_stock'=> 'integer',
        'stock_minimum' => 'integer',
    ];

    const CREATED_AT = 'cree_le';
    const UPDATED_AT = 'modifie_le';
    const DELETED_AT = 'supprime_le';

    // ── Relations ──────────────────────────────────────────
    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class, 'fournisseur_id');
    }

    // ── Accessors ──────────────────────────────────────────
    public function getStatutStockAttribute(): string
    {
        if ($this->quantite_stock <= 0)              return 'out';
        if ($this->quantite_stock <= $this->stock_minimum) return 'low';
        return 'ok';
    }
}