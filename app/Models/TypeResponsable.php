<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TypeResponsable extends Model
{
    use HasFactory;

    protected $fillable = ['libelle'];

    public function responsables()
    {
        return $this->hasMany(Responsable::class, 'type_id');
    }
}
