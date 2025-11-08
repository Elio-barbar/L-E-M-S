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
        Schema::create('observer_accreditation', function (Blueprint $table) {
            $table->string('obs_acc_id', 36)->primary();
            $table->string('mission_id', 36);
            $table->string('badge_no', 40)->unique();
            // UPDATED: Split holder names into first, middle, last for AR and EN
            $table->string('holder_first_name_ar', 50)->nullable();
            $table->string('holder_middle_name_ar', 50)->nullable();
            $table->string('holder_last_name_ar', 50)->nullable();
            $table->string('holder_first_name_en', 50);
            $table->string('holder_middle_name_en', 50)->nullable();
            $table->string('holder_last_name_en', 50);
            $table->timestamp('valid_from')->nullable();
            $table->timestamp('valid_to')->nullable();
            $table->foreign('mission_id')->references('mission_id')->on('observer_mission')->onDelete('cascade')->onUpdate('cascade');
            $table->timestamps(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('observer_accreditation');
    }
};
