<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Client;
use App\Models\Chambre;

class Reservation extends Model
{
    protected $fillable=[
        'date_creation',
        'date_arrivee',
        'date_depart',
        'nbr_personnes',
        'statut',
        'client_id',
        'chambre_id'
    ];
    public function client(){
        return $this->belongsTo(Client::class,'client_id');
    }
    public function chambre(){
        return $this->belongsTo(Chambre::class,'chambre_id');
    }
}
