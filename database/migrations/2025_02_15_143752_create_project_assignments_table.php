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
        Schema::create('project_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            $table->foreignId('expert_id')->nullable()->constrained('experts')->onDelete('cascade'); // Projet attribué à un expert
            $table->foreignId('team_id')->nullable()->constrained('teams')->onDelete('cascade'); // Projet attribué à une équipe
            $table->timestamp('deadline')->nullable();
            $table->foreignId('leader_id')->nullable()->constrained('experts')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_assignments');
    }
};
