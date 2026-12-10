<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TypeChambre;
use App\Models\Reservation;

class Chambre extends Model
{
    protected $fillable =[
        'etage',
        'etat',
        'typechambre_id',
    ];

    public function typeChambres()
    {
        return $this->belongsTo(TypeChambre::class, 'typechambre_id');
    }
    public function reservations()
    {
        return $this->hasMany(Reservation::class,'chambre_id');
    }
}
