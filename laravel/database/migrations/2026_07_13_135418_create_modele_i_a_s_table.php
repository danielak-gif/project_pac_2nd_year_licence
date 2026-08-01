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
        Schema::create('modele_i_a_s', function (Blueprint $table) {
            $table->id();
            $table->string('nom_algorithme');
            $table->string('version');
            $table->float('score_precision');
            $table->float('mae_score');
            $table->float('rmse_score');
            $table->boolean('est_actif');
            $table->boolean('entraine');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modele_i_a_s');
    }
};
