<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Quartier extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'commune_id'];

    public function commune()
    {
        return $this->belongsTo(Commune::class);
    }

    public function responsables()
    {
        return $this->hasMany(Responsable::class);
    }
}
