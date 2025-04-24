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
        Schema::create('validation_semstres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained("students");
            $table->string('semestre');
            $table->integer("credit");
            $table->double("moyenne_semestre");

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('validation_semstres');
    }
};
