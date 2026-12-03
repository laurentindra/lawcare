<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('legal_regulations')) {
            Schema::create('legal_regulations', function (Blueprint $table) {
                $table->id();
                $table->string('regulation_number', 120);
                $table->integer('year')->nullable();
                $table->string('category', 100);
                $table->string('title', 255);
                $table->string('status', 40)->default('active');
                $table->string('issuing_institution', 150)->nullable();
                $table->text('summary')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_regulations');
    }
};