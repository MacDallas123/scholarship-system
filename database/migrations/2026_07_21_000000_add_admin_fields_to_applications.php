<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            if (!Schema::hasColumn('applications', 'admin_notes')) {
                $table->text('admin_notes')->nullable()->after('university_feedback');
            }
        });

        Schema::table('universities', function (Blueprint $table) {
            if (!Schema::hasColumn('universities', 'total_applications')) {
                $table->integer('total_applications')->default(0)->after('programs_offered');
            }
            if (!Schema::hasColumn('universities', 'accepted_applications')) {
                $table->integer('accepted_applications')->default(0)->after('total_applications');
            }
            if (!Schema::hasColumn('universities', 'course_count')) {
                $table->integer('course_count')->default(0)->after('accepted_applications');
            }
            if (!Schema::hasColumn('universities', 'last_synced_at')) {
                $table->timestamp('last_synced_at')->nullable()->after('course_count');
            }
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            if (Schema::hasColumn('applications', 'admin_notes')) {
                $table->dropColumn('admin_notes');
            }
        });

        Schema::table('universities', function (Blueprint $table) {
            $columns = ['total_applications', 'accepted_applications', 'course_count', 'last_synced_at'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('universities', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

