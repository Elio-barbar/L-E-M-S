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
        Schema::create('result_history', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('result_id')->constrained('results')->cascadeOnDelete();
            $table->foreignUuid('modified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('old_values');
            $table->json('new_values');
            $table->text('reason')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('result_id');
            $table->index('modified_by');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('result_history');
    }
};
