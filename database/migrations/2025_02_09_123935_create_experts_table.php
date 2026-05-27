<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void{
        Schema::create('experts', function (Blueprint $table) {
            $table->id();
            $table->string('lastname');
            $table->string('firstname');
            $table->string('username')->nullable()->unique();
            $table->string('email')->unique();
            $table->string('identifier')->unique();
            $table->string('password');
            $table->string('phone')->nullable();
            $table->tinyInteger('status')->default(0);
            $table->text('bio')->nullable();
            $table->string('profession')->nullable();
            $table->string('level')->nullable();
            $table->string('image')->nullable();

            $table->text('address')->nullable();
            $table->string('country')->nullable();
            $table->string('gender')->nullable();
            $table->string('religion')->nullable();

            $table->string('email_code')->nullable();
            $table->timestamp('resend_time')->nullable();
            $table->timestamp('email_code_expires_at')->nullable();
            $table->timestamp('email_verified_at')->nullable();



            $table->string('password_reset_token')->nullable();
            $table->timestamp('password_reset_expires_at')->nullable();

            $table->string('emergency_contact')->nullable();
            $table->integer('experience_years')->default(0);
            $table->timestamp('last_login_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experts');
    }
};
