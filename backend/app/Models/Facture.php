<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Sejour;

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
}
