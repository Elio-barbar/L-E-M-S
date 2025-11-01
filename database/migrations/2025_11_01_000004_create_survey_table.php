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
        Schema::create('survey', function (Blueprint $table) {
            $table->uuid('survey_id')->primary();
            $table->foreignUuid('election_id')->constrained('election', 'election_id')->restrictOnDelete();
            $table->string('title', 200);
            $table->string('org', 150)->nullable()->comment('Polling organization');
            $table->string('methodology', 200)->nullable();
            $table->integer('sample_size')->nullable();
            $table->date('field_start')->nullable()->comment('Field work start date');
            $table->date('field_end')->nullable()->comment('Field work end date');
            $table->decimal('margin_error', 4, 2)->nullable()->comment('Margin of error percentage');
            $table->string('url', 250)->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('election_id');
            $table->index('org');
            $table->index('field_start');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('survey');
    }
};
