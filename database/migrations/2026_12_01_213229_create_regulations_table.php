<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('regulations', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('regulation_number');
            $table->unsignedSmallInteger('year');
            $table->string('category');
            $table->string('issuing_institution')->nullable();
            $table->string('status')->default('active'); // active, amended, revoked
            $table->date('published_date')->nullable();
            $table->string('source_url')->nullable();
            $table->string('pdf_path')->nullable();
            $table->longText('summary')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('regulations');
    }
};