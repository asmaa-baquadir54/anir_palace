<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Reciptionniste extends Model
{
    protected $fillable=[
        'user_id',
        'matricule',
        'nom',
        'prenom'
    ];
    public function user(){
        return $this->belongsTo(User::class,'user_id');
    }
}
