<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Normalizes the candidate_pref_votes_json field from count_record table.
     * Stores the manually entered preferential vote total for each CANDIDATE in a specific batch.
     */
    public function up(): void
    {
        Schema::create('count_candidate_total', function (Blueprint $table) {
            $table->char('count_id', 36);
            $table->char('candidate_id', 36);
            $table->integer('vote_count');
            
            $table->primary(['count_id', 'candidate_id']);
            $table->foreign('count_id')
                  ->references('count_id')
                  ->on('count_record')
                  ->onDelete('cascade');
            $table->foreign('candidate_id')
                  ->references('candidate_id')
                  ->on('candidate')
                  ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('count_candidate_total');
    }
};
