<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $table = 'categories';

    protected $fillable = [
        'nom',
        'identifiant',
        'description',
    ];

    const CREATED_AT = 'cree_le';
    const UPDATED_AT = 'modifie_le';

    public function produits()
    {
        return $this->hasMany(Produit::class, 'categorie_id');
    }
}