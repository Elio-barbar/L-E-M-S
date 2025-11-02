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
        Schema::create('observer_mission', function (Blueprint $table) {
            $table->string('mission_id', 36)->primary();
            $table->string('org_name', 150);
            $table->enum('type', ['Domestic', 'International']);
            $table->string('accred_decree_no', 60)->nullable();
            $table->string('contact_email', 150)->nullable();
            $table->string('contact_person', 150)->nullable();
            $table->string('contact_phone', 20)->nullable();
            $table->enum('accreditation_status', ['pending_approval', 'approved', 'rejected', 'suspended'])->default('pending_approval');
            $table->timestamps(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('observer_mission');
    }
};
