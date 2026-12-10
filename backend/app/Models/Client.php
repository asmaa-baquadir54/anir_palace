<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Client extends Model
{
    protected $fillable=[
        'user_id',
        'CIN',
        'nom',
        'prenom',
        'telephone'
    ];
    public function user(){
        return $this->belongsTo(User::class,'user_id');
    }
}
