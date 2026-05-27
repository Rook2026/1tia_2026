<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void{
        Schema::create('likes', function (Blueprint $table) {
            $table->id();
            $table->morphs('likeable'); // Crée likeable_id et likeable_type
            $table->unsignedBigInteger('user_id'); // Qui a liké
            $table->string('user_type'); // "Expert", "Client" ou "Admin"
            $table->timestamps();
            // Clé étrangère sur `user_id` (sans contrainte car users n'existe pas)
            $table->index(['user_id', 'user_type']); // Optimisation des requêtes
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('likes');
    }
};
