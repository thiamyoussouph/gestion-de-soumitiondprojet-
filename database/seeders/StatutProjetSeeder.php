<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StatutProjet;

class StatutProjetSeeder extends Seeder
{
    public function run(): void
    {
        StatutProjet::insert([
            ['libelle' => 'Soumis', 'created_at' => now(), 'updated_at' => now()],
            ['libelle' => 'Validé', 'created_at' => now(), 'updated_at' => now()],
            ['libelle' => 'Rejeté', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
