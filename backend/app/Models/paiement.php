<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class paiement extends Model
{
    protected $fillable=[
        'facture_id',
        'date_paiement',
        'montant',
        'mode_paiement'
    ];
    public function facture(){
        return $this->belongsTo(Facture::class,'facture_id');
    }
}
