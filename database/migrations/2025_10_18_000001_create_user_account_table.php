<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('user')) {
            return;
        }

        Schema::create('user', function (Blueprint $table) {
            $table->char('user_id', 36)->primary();
            $table->string('username', 60)->unique();
            $table->string('password_hash', 120);
            // UPDATED: Split names into first, middle, last for EN and AR
            $table->string('first_name_en', 50);
            $table->string('middle_name_en', 50)->nullable();
            $table->string('last_name_en', 50);
            $table->string('first_name_ar', 50)->nullable();
            $table->string('middle_name_ar', 50)->nullable();
            $table->string('last_name_ar', 50)->nullable();
            $table->string('email', 150)->unique()->nullable();
            $table->string('phone', 40)->nullable();
            $table->enum('status', ['Active', 'Suspended'])->default('Active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user');
    }
};
