<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
}
