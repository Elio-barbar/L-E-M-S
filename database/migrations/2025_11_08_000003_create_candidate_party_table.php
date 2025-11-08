<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Junction table for candidate-party relationship with time tracking.
     */
    public function up(): void
    {
        Schema::create('candidate_party', function (Blueprint $table) {
            $table->char('candidate_id', 36);
            $table->char('party_id', 36);
            $table->date('start_date')->nullable(); // The date they joined the party
            $table->date('end_date')->nullable(); // The date they left
            
            $table->primary(['candidate_id', 'party_id']);
            $table->foreign('candidate_id')
                  ->references('candidate_id')
                  ->on('candidate')
                  ->onDelete('cascade');
            $table->foreign('party_id')
                  ->references('party_id')
                  ->on('party')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidate_party');
    }
};
