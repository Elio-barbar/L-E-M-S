<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('user_account')) {
            return;
        }

        Schema::create('user_account', function (Blueprint $table) {
            $table->string('user_id', 36)->primary();
            $table->string('username', 60)->unique();
            $table->string('password_hash', 120);
            $table->string('full_name', 150)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('org_unit', 120)->nullable();
            $table->enum('status', ['Active', 'Suspended'])->default('Active');
            $table->timestamps(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_account');
    }
};
