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
        Schema::create('survey_result', function (Blueprint $table) {
            $table->uuid('surv_res_id')->primary();
            $table->foreignUuid('survey_id')->constrained('survey', 'survey_id')->cascadeOnDelete();
            $table->foreignUuid('zone_id')->nullable()->constrained('electoral_zone', 'zone_id')->nullOnDelete();
            $table->enum('subject_type', ['Candidate', 'List', 'Party']);
            $table->uuid('subject_id')->comment('ID of candidate, list, or party');
            $table->enum('metric', ['Intent', 'Approval'])->default('Intent');
            $table->decimal('value_pct', 5, 2)->nullable()->comment('Percentage value');
            $table->timestamps();
            
            // Indexes
            $table->index('survey_id');
            $table->index('zone_id');
            $table->index(['subject_type', 'subject_id']);
            $table->index('metric');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('survey_result');
    }
};
