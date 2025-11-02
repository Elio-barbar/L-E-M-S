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
        Schema::create('adjudications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('complaint_id')->constrained('complaints')->cascadeOnDelete();
            $table->foreignUuid('adjudicated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('decision', ['upheld', 'dismissed', 'partially_upheld'])->nullable();
            $table->text('reasoning');
            $table->json('actions_taken')->nullable(); // Remedial actions
            $table->timestamp('adjudicated_at');
            $table->timestamps();
            
            // Indexes
            $table->index('complaint_id');
            $table->index('adjudicated_by');
            $table->index('decision');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adjudications');
    }
};
