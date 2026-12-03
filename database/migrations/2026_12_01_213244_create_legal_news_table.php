<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legal_news', function (Blueprint $table) {
            $table->id();
            $table->foreignId('regulation_id')->nullable()->constrained('regulations')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category');
            $table->string('image_path')->nullable();
            $table->string('source_name')->nullable();
            $table->string('author')->nullable();
            $table->longText('content');
            $table->boolean('is_featured')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_news');
    }
};