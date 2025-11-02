<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('voter_opinion')) {
            Schema::create('voter_opinion', function (Blueprint $table) {
                $table->string('opinion_id', 36)->primary();
                $table->string('voter_id', 36);
                $table->string('election_id', 36);
                $table->enum('subject_type', ['Candidate', 'List', 'Party']);
                $table->string('subject_id', 36);
                $table->enum('sentiment', ['With', 'Against', 'Neutral', 'Unknown', 'positive', 'negative', 'undecided']);
                $table->date('survey_date');
                $table->text('notes')->nullable();
                $table->string('recorded_by', 36)->nullable();
                $table->foreign('voter_id')->references('voter_id')->on('voter')->onDelete('cascade')->onUpdate('cascade');
                $table->foreign('election_id')->references('election_id')->on('election')->onDelete('cascade')->onUpdate('cascade');
                $table->foreign('recorded_by')->references('id')->on('users')->onDelete('set null')->onUpdate('cascade');
                $table->timestamps(0);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('voter_opinion');
    }
};
