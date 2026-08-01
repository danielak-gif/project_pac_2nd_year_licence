<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('statistiques_escales', function (Blueprint $table) {
            $table->id();
            $table->float('temps_attente_reel');
            $table->float('volume_marchandise');
            $table->float('rendement_manutention');
            $table->float('rendement_moyen_derniers_navires');
            $table->integer('nb_navires_meme_type_a_quai');
            $table->float('quantite_totale_a_decharge_a_quai');
            $table->float('temps_moyen_attente_rade_derniers_navires');
            $table->integer('nb_erreurs_detectees');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('statistiques_escales');
    }
};
