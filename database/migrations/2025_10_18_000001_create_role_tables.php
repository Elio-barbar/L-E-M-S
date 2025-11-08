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
        Schema::create('role', function (Blueprint $table) {
            $table->char('role_id', 36)->primary();
            $table->string('code', 40)->unique();
            $table->string('name', 100);
            $table->text('description')->nullable();
        });

        Schema::create('role_assignment', function (Blueprint $table) {
            $table->char('role_asg_id', 36)->primary();
            $table->char('user_id', 36);
            $table->char('role_id', 36);
            $table->timestamp('start_ts')->nullable();
            $table->timestamp('end_ts')->nullable();
            
            $table->unique(['user_id', 'role_id']);
            $table->foreign('user_id')->references('user_id')->on('user')->onDelete('cascade');
            $table->foreign('role_id')->references('role_id')->on('role')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_assignment');
        Schema::dropIfExists('role');
    }
};
