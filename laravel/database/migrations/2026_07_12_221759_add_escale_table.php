<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**j
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('escales', function (Blueprint $table) {
            $table->id();
            $table->string('numero_escale');
            $table->string('type_cargaison');
            $table->string('poste_a_quai_prevu');
            $table->dateTime('date_arrivee_rade');
            $table->dateTime('date_debut_mouillage');
            $table->dateTime('date_fin_mouillage');
            $table->string('statut_escale');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('escales');
    }
};
