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
        Schema::create('debate', function (Blueprint $table) {
            $table->uuid('debate_id')->primary();
            $table->foreignUuid('election_id')->constrained('election', 'election_id')->restrictOnDelete();
            $table->string('topic', 200);
            $table->string('host_org', 150)->nullable();
            $table->string('venue', 200)->nullable();
            $table->timestamp('start_ts')->nullable();
            $table->timestamp('end_ts')->nullable();
            $table->string('broadcast_url', 250)->nullable();
            $table->enum('status', ['Scheduled', 'Completed', 'Cancelled'])->default('Scheduled');
            $table->timestamps();
            
            // Indexes
            $table->index('election_id');
            $table->index('status');
            $table->index('start_ts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('debate');
    }
};
