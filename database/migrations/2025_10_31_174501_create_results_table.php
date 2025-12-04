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
        Schema::create('result', function (Blueprint $table) {
            $table->string('result_id', 36)->primary();
            $table->string('election_id', 36);
            $table->string('zone_id', 36);
            $table->string('candidate_id', 36)->nullable(); // Made nullable for list-only results
            $table->string('list_id', 36);
            $table->integer('total_list_votes_in_zone')->nullable();
            $table->integer('total_preferential_votes');
            $table->integer('rank_in_list')->nullable();
            $table->integer('seats_won')->default(0);
            $table->boolean('is_winner')->default(false);
            $table->enum('status', ['Preliminary', 'Official', 'Contested'])->default('Preliminary');
            $table->timestamp('published_at')->nullable();
            $table->foreign('election_id')->references('election_id')->on('election')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('zone_id')->references('zone_id')->on('electoral_zone')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('candidate_id')->references('candidate_id')->on('candidate')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('list_id')->references('list_id')->on('list')->onDelete('restrict')->onUpdate('cascade');
            // $table->unique(['election_id', 'candidate_id']); // Removed strict unique constraint to allow nulls
            $table->timestamps(0);
            
            // Indexes
            $table->index(['election_id', 'zone_id']);
            $table->index('candidate_id');
            $table->index('list_id');
            $table->index('is_winner');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('result');
    }
};
