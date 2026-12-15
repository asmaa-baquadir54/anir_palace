<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Reservation;
use App\Models\ServiceSupplementaire;

class Sejour extends Model
{
    protected $fillable=[
        'reservation_id',
        'dateArrivee',
        'dateDepart',
    ];
    public function reservation(){
        return $this->belongsTo(Reservation::class,'reservation_id');
    }
    public function servicesSupplementaires()
    {
        return $this->hasMany(ServiceSupplementaire::class, 'sejour_id');
    }
}
