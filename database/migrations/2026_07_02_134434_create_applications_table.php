<?php
// database/migrations/2026_07_02_134434_create_applications_table.php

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
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('university_id')->nullable()->constrained()->onDelete('set null');
            $table->string('application_reference')->unique();
            
            // Status fields
            $table->enum('status', [
                'draft',
                'pending_payment',
                'payment_verified',
                'processing',
                'reviewed',
                'accepted',
                'rejected'
            ])->default('draft');
            
            // Payment fields
            $table->string('transaction_reference')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('mobile_number')->nullable();
            $table->enum('payment_status', ['pending', 'verified', 'failed'])->default('pending');
            $table->timestamp('payment_confirmed_at')->nullable();
            
            // Application data
            $table->json('documents_uploaded')->nullable();
            $table->json('selected_courses')->nullable();
            $table->json('preferred_countries')->nullable();
            
            // Options
            $table->boolean('is_priority')->default(false);
            $table->text('additional_requirements')->nullable();
            $table->text('additional_notes')->nullable();
            $table->boolean('is_anonymous')->default(false);
            
            // Admin fields
            $table->text('admin_notes')->nullable();
            
            // Timestamps
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('payment_verified_at')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('university_viewed_at')->nullable();
            
            // Feedback
            $table->text('university_feedback')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};