<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medical_cases', function (Blueprint $table) {
            $table->id();
            $table->string('diagnostic');
            $table->string('tranche_age');
            $table->text('symptomes');
            $table->string('nom_molecule')->nullable(); // Permet d'être vide si besoin
            $table->string('posologie')->nullable();
            $table->string('efficacite')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade'); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_cases');
    }
};