<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $table = 'clients';
    const CREATED_AT = 'cree_le';
    const UPDATED_AT = 'modifie_le';

    protected $fillable = ['nom','email','telephone','adresse'];

    public function ventes()   { return $this->hasMany(Vente::class, 'client_id'); }
    public function factures() { return $this->hasMany(Facture::class, 'client_id'); }
}