<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Sejour;

class ServiceSupplementaire extends Model
{
    protected $fillable=[
        'sejour_id',
        'nom_service',
        'prix'
    ];
    public function sejour(){
        return $this->belongsTo(Sejour::class,'sejour_id');
    }
}
