<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->string('reference_code', 40)->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('service_type', 120)->nullable();
                $table->unsignedBigInteger('amount')->default(0);
                $table->string('method', 80)->nullable();
                $table->string('status', 40)->default('successful');
                $table->string('payout_status', 40)->default('pending');
                $table->text('admin_notes')->nullable();
                $table->timestamps();
            });
            return;
        }

        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'reference_code')) {
                $table->string('reference_code', 40)->nullable();
            }
            if (!Schema::hasColumn('payments', 'service_type')) {
                $table->string('service_type', 120)->nullable();
            }
            if (!Schema::hasColumn('payments', 'method')) {
                $table->string('method', 80)->nullable();
            }
            if (!Schema::hasColumn('payments', 'payout_status')) {
                $table->string('payout_status', 40)->default('pending');
            }
            if (!Schema::hasColumn('payments', 'admin_notes')) {
                $table->text('admin_notes')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};