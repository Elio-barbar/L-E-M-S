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
        Schema::create('result_audits', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('election_id')->constrained('election')->cascadeOnDelete();
            $table->foreignUuid('electoral_zone_id')->nullable()->constrained('electoral_zone')->nullOnDelete();
            $table->foreignUuid('audited_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('audit_status', ['pending', 'in_progress', 'passed', 'failed'])->default('pending');
            $table->text('findings')->nullable();
            $table->json('discrepancies')->nullable();
            $table->timestamp('audit_started_at')->nullable();
            $table->timestamp('audit_completed_at')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index(['election_id', 'electoral_zone_id']);
            $table->index('audit_status');
            $table->index('audited_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('result_audits');
    }
};
