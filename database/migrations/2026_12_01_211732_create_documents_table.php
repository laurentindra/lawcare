<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('legal_case_id')->nullable()->constrained('legal_cases')->nullOnDelete();
            $table->foreignId('uploader_id')->constrained('users')->cascadeOnDelete();
            $table->string('file_name');
            $table->string('file_path');
            $table->string('file_type'); // pdf, jpg, png, docx
            $table->unsignedBigInteger('file_size')->default(0); // dalam bytes
            $table->string('category')->default('uploaded'); // uploaded, lawyer_shared, ai_report, consultation_summary
            $table->longText('ai_analysis_result')->nullable(); // Hasil review kontrak/dokumen oleh AI
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};