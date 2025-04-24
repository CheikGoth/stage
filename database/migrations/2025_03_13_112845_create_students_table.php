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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->integer('matricule')->unsigned()->unique(); // Matricule field, unique
            $table->string('email')->unique(); // Email field, unique
            $table->string('nom'); // Name field
            $table->string('prenom'); // Surname field
            $table->string('filiere'); // Filiere field
            $table->string('niveaux'); // Niveaux field
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
