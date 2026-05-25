<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('traitements', function (Blueprint $table) {
        $table->id();
        $table->foreignId('medical_case_id')->constrained()->onDelete('cascade');
        $table->string('nom_molecule');
        $table->string('posologie');
        $table->integer('efficacite'); // Score de 1 à 5
        $table->text('observations')->nullable();
        $table->timestamps();
    });
}
    public function medicalCase() 
    {
       return $this->belongsTo(MedicalCase::class);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('traitements');
    }
};
