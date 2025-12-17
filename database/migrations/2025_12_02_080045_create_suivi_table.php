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
        Schema::create('suivis', function (Blueprint $table) {
            // Optionnel : $table->id(); // Pas nécessaire si on utilise une clé primaire composite
            $table->unsignedBigInteger('suiveur_id');
            $table->unsignedBigInteger('suivi_id');

            // Création des clés étrangères avec suppression en cascade
            $table->foreign('suiveur_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('suivi_id')->references('id')->on('users')->onDelete('cascade');

            // Empêche les doublons (ex: User 1 ne peut pas suivre User 2 deux fois)
            $table->primary(['suiveur_id', 'suivi_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('suivis', function (Blueprint $table) {
            Schema::dropIfExists('suivis');
        });
    }
};
