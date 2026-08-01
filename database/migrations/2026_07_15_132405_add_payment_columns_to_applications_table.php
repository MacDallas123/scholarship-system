<?php
// database/migrations/2026_07_15_000000_add_payment_columns_to_applications_table.php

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
        Schema::table('applications', function (Blueprint $table) {
            // Check if columns exist before adding to avoid errors
            
            if (!Schema::hasColumn('applications', 'transaction_reference')) {
                $table->string('transaction_reference')->nullable()->after('payment_verified_at');
            }
            
            if (!Schema::hasColumn('applications', 'payment_method')) {
                $table->string('payment_method')->nullable()->after('transaction_reference');
            }
            
            if (!Schema::hasColumn('applications', 'mobile_number')) {
                $table->string('mobile_number')->nullable()->after('payment_method');
            }
            
            if (!Schema::hasColumn('applications', 'payment_status')) {
                $table->enum('payment_status', ['pending', 'verified', 'failed'])->default('pending')->after('mobile_number');
            }
            
            if (!Schema::hasColumn('applications', 'payment_confirmed_at')) {
                $table->timestamp('payment_confirmed_at')->nullable()->after('payment_status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $columns = [
                'transaction_reference',
                'payment_method',
                'mobile_number',
                'payment_status',
                'payment_confirmed_at'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('applications', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};