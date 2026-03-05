<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Fournisseur extends Model
{
    protected $table = 'fournisseurs';

    protected $fillable = [
        'nom',
        'email',
        'telephone',
        'adresse',
        'ville',
    ];

    const CREATED_AT = 'cree_le';
    const UPDATED_AT = 'modifie_le';

    // ── Relations ──────────────────────────────────────────
    public function produits()
    {
        return $this->hasMany(Produit::class, 'fournisseur_id');
    }
}