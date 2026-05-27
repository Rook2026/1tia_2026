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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained()->onDelete('cascade'); // Relation avec articles
            // L'auteur du commentaire (peut être un expert, client ou admin)
            $table->unsignedBigInteger('author_id');
            $table->string('author_type'); // "Expert", "Client" ou "Admin"
            $table->text('comment');
            $table->timestamps();
            // Index pour optimiser les recherches par author_id et author_type
            $table->index(['author_id', 'author_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
