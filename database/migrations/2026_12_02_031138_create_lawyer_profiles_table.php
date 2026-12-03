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
    Schema::create('lawyer_profiles', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->string('specialty'); // Employment, Family Law, Property, dll.
        $table->unsignedInteger('experience_years')->default(1);
        $table->unsignedInteger('fee')->default(200000); // Tarif per 30 menit
        $table->decimal('rating', 2, 1)->default(5.0);
        $table->string('next_available')->nullable(); // Contoh: "Today, 15:30"
        $table->string('avatar')->nullable(); // Path foto profil
        $table->string('bar_number')->nullable(); // Nomor izin advokat (PERADI/KAI)
        $table->boolean('is_verified')->default(false);
        $table->text('bio')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lawyer_profiles');
    }
};
