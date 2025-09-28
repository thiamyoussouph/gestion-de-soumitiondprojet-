<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Responsable extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', 'prenom', 'email', 'telephone', 'quartier_id', 'type_id'
    ];

    public function quartier()
    {
        return $this->belongsTo(Quartier::class);
    }

    public function type()
    {
        return $this->belongsTo(TypeResponsable::class, 'type_id');
    }

    public function projets()
    {
        return $this->hasMany(Projet::class);
    }
}
