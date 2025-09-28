<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('projets', function (Blueprint $table) {
            $table->id();
            $table->string('nom_projet');
            $table->string('objet_projet');
            $table->string('duree_execution');
            $table->date('debut_execution');
            $table->date('fin_execution');
            $table->string('zone_execution');
            $table->string('contact');
            $table->string('innovation');
            $table->text('resume');
            $table->text('description_generale');
            $table->text('description_objectif');
            $table->double('subvention_sollicitee');
            $table->double('apport_personnel');
            $table->double('total_budget');
            $table->text('description_activite');
            $table->text('ressource_humaine');
            $table->text('description_resultat');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('offre_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('statut_projet_id')->constrained()->onDelete('cascade');
            $table->foreignId('responsable_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projets');
    }
};
