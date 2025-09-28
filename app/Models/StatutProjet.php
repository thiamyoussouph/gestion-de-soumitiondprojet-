<?php

namespace App\Models;

use App\Models\Projet;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StatutProjet extends Model
{
    use HasFactory;

    protected $fillable = ['libelle'];
    public function projets()
{
    return $this->hasMany(Projet::class, 'statut_projet_id');
}
}
