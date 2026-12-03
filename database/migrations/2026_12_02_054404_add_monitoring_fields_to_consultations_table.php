<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('consultations')) {
            return;
        }

        Schema::table('consultations', function (Blueprint $table) {
            if (!Schema::hasColumn('consultations', 'case_code')) {
                $table->string('case_code', 30)->nullable();
            }
            if (!Schema::hasColumn('consultations', 'topic')) {
                $table->string('topic')->nullable();
            }
            if (!Schema::hasColumn('consultations', 'type')) {
                $table->string('type', 20)->default('Chat');
            }
            if (!Schema::hasColumn('consultations', 'is_reported')) {
                $table->boolean('is_reported')->default(false);
            }
            if (!Schema::hasColumn('consultations', 'report_reason')) {
                $table->text('report_reason')->nullable();
            }
            if (!Schema::hasColumn('consultations', 'admin_notes')) {
                $table->text('admin_notes')->nullable();
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('consultations')) {
            return;
        }

        Schema::table('consultations', function (Blueprint $table) {
            $cols = array_filter(
                ['case_code', 'topic', 'type', 'is_reported', 'report_reason', 'admin_notes'],
                fn($c) => Schema::hasColumn('consultations', $c)
            );
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};