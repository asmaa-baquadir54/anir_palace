<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Sejour;
use App\Models\Paiement;

class Facture extends Model
{
    protected $fillable=[
        'sejour_id',
        'date_emission',
        'montant_total',
        'statut'
    ];
    
    public function sejour(){
        return $this->belongsTo(Sejour::class,'sejour_id');
    }

    public function paiements(){
        return $this->hasMany(Paiement::class,'facture_id');
    }
}
