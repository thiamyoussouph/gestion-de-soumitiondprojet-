<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Offre extends Model
{
    use HasFactory;
    protected $casts = [
    'date_limite' => 'datetime',
];


    protected $fillable = ['titre', 'description', 'date_limite'];

    public function projets()
    {
        return $this->hasMany(Projet::class);
    }
}
