<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Article extends Model
{

    use HasFactory;
    protected $fillable = [
        "reference",
        "name",
        "description",
        "qtestock",
        "prix",
        "image",
        "marque",
        "categorieID",
    ];
    public function categorie()
    {
        return $this->hasMany(Categorie::class);
    }
 
    public function LigneCommandes()
    {
        return $this->hasMany(LigneCommande::class);
    }
}
