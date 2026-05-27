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
        Schema::create('feedback', function (Blueprint $table) {
            $table->id();
            $table->nullableMorphs('reviewer'); // Qui a laissé l'avis ? (Client, Expert, Admin)
            $table->tinyInteger('rating')->unsigned(); // Note de 1 à 5
            $table->text('content')->nullable(); // Message du feedback
            $table->string('type')->default('public'); // "public" (avis client) ou "internal" (feedback interne)
            $table->timestamps();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feedback');
    }
};
