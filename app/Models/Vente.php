<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Vente extends Model
{
    protected $table = 'ventes';
    const CREATED_AT = 'cree_le';
    const UPDATED_AT = 'modifie_le';

    protected $fillable = [
        'reference','utilisateur_id','client_id','sous_total','remise',
        'taxe','total','montant_paye','monnaie_rendue','mode_paiement','statut','notes',
    ];

    public function client()      { return $this->belongsTo(Client::class, 'client_id'); }
    public function utilisateur() { return $this->belongsTo(User::class, 'utilisateur_id'); }
    public function lignes()      { return $this->hasMany(LigneVente::class, 'vente_id'); }
    public function facture()     { return $this->hasOne(Facture::class, 'vente_id'); }
}