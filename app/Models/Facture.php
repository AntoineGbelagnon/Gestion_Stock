<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    protected $table = 'factures';
    const CREATED_AT = 'cree_le';
    const UPDATED_AT = 'modifie_le';

    protected $fillable = [
        'numero','vente_id','client_id','date_emission','date_echeance','total','statut','notes',
    ];

    public function vente()  { return $this->belongsTo(Vente::class, 'vente_id'); }
    public function client() { return $this->belongsTo(Client::class, 'client_id'); }
}