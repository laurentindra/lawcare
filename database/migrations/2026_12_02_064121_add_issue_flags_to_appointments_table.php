<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('appointments')) {
            return;
        }

        Schema::table('appointments', function (Blueprint $table) {
            if (!Schema::hasColumn('appointments', 'has_dispute')) {
                $table->boolean('has_dispute')->default(false);
            }
            if (!Schema::hasColumn('appointments', 'reschedule_issue')) {
                $table->boolean('reschedule_issue')->default(false);
            }
            if (!Schema::hasColumn('appointments', 'admin_notes')) {
                $table->text('admin_notes')->nullable();
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('appointments')) {
            return;
        }

        Schema::table('appointments', function (Blueprint $table) {
            $cols = array_filter(
                ['has_dispute', 'reschedule_issue', 'admin_notes'],
                fn($c) => Schema::hasColumn('appointments', $c)
            );
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};