<?php
// database/migrations/2026_07_02_134433_create_students_table.php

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
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('first_name');
            $table->string('last_name');
            $table->date('date_of_birth');
            $table->string('nationality');
            $table->string('country_of_residence');
            $table->string('phone_number');
            $table->text('address');
            $table->string('academic_level');
            $table->string('field_of_study');
            $table->string('institution_name');
            $table->decimal('gpa', 3, 2)->nullable();
            $table->text('academic_achievements')->nullable();
            $table->text('professional_experience')->nullable();
            $table->text('motivation_letter')->nullable();
            $table->json('languages_spoken')->nullable();
            $table->json('preferred_countries')->nullable();
            $table->json('preferred_universities')->nullable();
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