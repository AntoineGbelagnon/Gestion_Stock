<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class LigneVente extends Model
{
    protected $table = 'lignes_vente';
    const CREATED_AT = 'cree_le';
    const UPDATED_AT = 'modifie_le';

    protected $fillable = [
        'vente_id','produit_id','nom_produit','prix_unitaire','quantite','remise','total',
    ];

    public function vente()   { return $this->belongsTo(Vente::class, 'vente_id'); }
    public function produit() { return $this->belongsTo(Produit::class, 'produit_id'); }
}