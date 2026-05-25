<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reception_sheets', function (Blueprint $table) {
            $table->id();
            // Informations Patient
            $table->string('nom_patient');
            $table->string('prenom_patient');
            $table->string('genre');
            $table->integer('age');
            
            // Constantes vitales prises à la réception
            $table->float('temperature')->nullable(); // en °C
            $table->string('tension_arterielle')->nullable(); // Ex: 12/8
            $table->integer('poids')->nullable(); // en kg
            
            // Motif de la visite
            $table->text('motif_consultation');
            
            // Statut de la fiche (en attente, pris en charge, terminé)
            $table->string('statut')->default('En attente');

            // Agent qui a enregistré la fiche
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reception_sheets');
    }
};