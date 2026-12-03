<?php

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
    Schema::create('legal_guides', function (Blueprint $table) {
    $table->id();
    $table->string('category');
    $table->string('title');
    $table->string('slug')->unique();
    $table->unsignedInteger('read_time_minutes')->default(5);
    $table->unsignedInteger('steps_count')->default(4);
    $table->string('gradient')->default('from-navy-800 to-navy-600');
    $table->longText('content')->nullable();
    $table->timestamps();
});
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legal_guides');
    }
};
