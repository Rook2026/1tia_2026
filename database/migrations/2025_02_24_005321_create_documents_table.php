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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('user_type')->nullable(); // 'App\Models\Client', 'App\Models\Expert', 'App\Models\Admin'
            $table->string('name');
            $table->string('path'); // Assure-toi de stocker un chemin correct (ex: storage/app/documents/)
            $table->unsignedBigInteger('size')->nullable(); // Stocker en octets (évite float/décimaux)
            $table->string('type')->nullable(); // MIME type ('application/pdf', 'image/png', etc.)
            $table->timestamps();
            // Index pour optimiser les recherches par user_id et user_type
            $table->index(['user_id', 'user_type']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
