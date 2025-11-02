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
        Schema::create('debate_participant', function (Blueprint $table) {
            $table->uuid('deb_part_id')->primary();
            $table->foreignUuid('debate_id')->constrained('debate', 'debate_id')->cascadeOnDelete();
            $table->foreignUuid('candidate_id')->nullable()->constrained('candidate', 'candidate_id')->nullOnDelete();
            $table->enum('role', ['Speaker', 'Moderator']);
            $table->timestamps();
            
            // Indexes
            $table->index('debate_id');
            $table->index('candidate_id');
            $table->index('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('debate_participant');
    }
};
