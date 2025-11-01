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
        Schema::create('results', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('election_id')->constrained('election')->cascadeOnDelete();
            $table->foreignUuid('electoral_zone_id')->nullable()->constrained('electoral_zone')->nullOnDelete();
            $table->foreignUuid('candidate_id')->nullable()->constrained('candidate')->nullOnDelete();
            $table->foreignUuid('list_id')->nullable()->constrained('list')->nullOnDelete();
            $table->integer('total_votes')->default(0);
            $table->integer('preferential_votes')->default(0);
            $table->decimal('vote_percentage', 5, 2)->default(0);
            $table->integer('seats_won')->default(0);
            $table->integer('rank')->nullable(); // Position in the results
            $table->boolean('is_winner')->default(false);
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index(['election_id', 'electoral_zone_id']);
            $table->index('candidate_id');
            $table->index('list_id');
            $table->index('is_published');
            $table->index('is_winner');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('results');
    }
};
