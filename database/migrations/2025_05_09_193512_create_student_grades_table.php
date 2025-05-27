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
        Schema::create('student_grades', function (Blueprint $table) {
            $table->id();
             // Student Info
             $table->integer('matricule')->unsigned()->unique(); 
             $table->string('email')->unique();
             $table->string('nom');
             $table->string('prenom');
             $table->string('filiere');
             $table->string('niveaux');
 
             // Subject Info
             $table->string('matiere_nom');
             $table->string('matiere_code');
             $table->integer('credit');
             $table->integer('semestre');
        
             //module
             
             $table->string("module");
             // Grades by evaluation type
             $table->double('note_dev')->nullable();      // type_evaluation 1
             $table->double('note_examen')->nullable();   // type_evaluation 2
             $table->double('note_session')->nullable();  // type_evaluation 3
 
             // Optional overall result fields
             $table->double('moyenne')->nullable();       
             $table->string('resultat')->nullable();      // VC, NV, CE, etc.
 
             $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_grades');
    }
};
