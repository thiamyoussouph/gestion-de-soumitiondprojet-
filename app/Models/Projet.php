<?php

namespace App\Models;

use App\Models\StatutProjet;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Projet extends Model
{
    use HasFactory;
 protected $casts = [
    'debut_execution' => 'datetime',
    'fin_execution' => 'datetime',
];
    protected $fillable = [
        'nom_projet', 'objet_projet', 'duree_execution',
        'debut_execution', 'fin_execution', 'zone_execution',
        'contact', 'innovation', 'resume', 'description_generale',
        'description_objectif', 'subvention_sollicitee', 'apport_personnel',
        'total_budget', 'description_activite', 'ressource_humaine',
        'description_resultat', 'user_id', 'offre_id', 'statut_projet_id',
        'responsable_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function offre()
    {
        return $this->belongsTo(Offre::class);
    }

    public function statut()
    {
        return $this->belongsTo(StatutProjet::class, 'statut_projet_id');
    }

    public function responsable()
    {
        return $this->belongsTo(Responsable::class);
    }
}
