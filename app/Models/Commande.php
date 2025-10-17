<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $fillable = [
        'total',
        'dateCommande',
        'userID',
    ];
    public function users(){
        return $this->belongsTo(User::class);
    }
    public function lignes()
    {
        return $this->hasMany(LigneCommande::class, 'commandeID');
    }
}
