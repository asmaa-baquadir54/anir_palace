<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Chambre;
class TypeChambre extends Model
{
    protected $fillable=[
        'libelle',
        'capacite_max',
        'tarif_par_nuit'
    ];
    public function chambres(){ 

        return $this->hasMany(Chambre::class, 'typechambre_id');
    }
}
