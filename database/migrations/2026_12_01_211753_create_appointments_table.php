<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('appointments')) {
            Schema::create('appointments', function (Blueprint $table) {
                $table->id();
                $table->string('appointment_code', 30)->nullable();
                $table->string('case_code', 30)->nullable();
                $table->unsignedBigInteger('client_id')->nullable();
                $table->unsignedBigInteger('lawyer_profile_id')->nullable();
                $table->string('topic')->nullable();
                $table->dateTime('scheduled_at')->nullable();
                $table->integer('duration_minutes')->default(60);
                $table->string('mode', 40)->default('Video Call');
                $table->string('location_or_link')->nullable();
                $table->string('status', 30)->default('pending');
                $table->text('admin_notes')->nullable();
                $table->timestamps();
            });
            return;
        }

        Schema::table('appointments', function (Blueprint $table) {
            if (!Schema::hasColumn('appointments', 'appointment_code')) {
                $table->string('appointment_code', 30)->nullable();
            }
            if (!Schema::hasColumn('appointments', 'case_code')) {
                $table->string('case_code', 30)->nullable();
            }
            if (!Schema::hasColumn('appointments', 'topic')) {
                $table->string('topic')->nullable();
            }
            if (!Schema::hasColumn('appointments', 'scheduled_at')) {
                $table->dateTime('scheduled_at')->nullable();
            }
            if (!Schema::hasColumn('appointments', 'duration_minutes')) {
                $table->integer('duration_minutes')->default(60);
            }
            if (!Schema::hasColumn('appointments', 'mode')) {
                $table->string('mode', 40)->default('Video Call');
            }
            if (!Schema::hasColumn('appointments', 'location_or_link')) {
                $table->string('location_or_link')->nullable();
            }
            if (!Schema::hasColumn('appointments', 'admin_notes')) {
                $table->text('admin_notes')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};