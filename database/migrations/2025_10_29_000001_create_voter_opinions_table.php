<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('voter_opinions')) {
            Schema::create('voter_opinions', function (Blueprint $table) {
                $table->uuid('opinion_id')->primary();
                // Use string(36) columns for compatibility across MySQL/SQLite in tests and
                // avoid creating strict foreign key constraints which can fail under
                // differing engines or existing schema variations.
                $table->string('voter_id', 36);
                $table->string('party_id', 36);
                $table->string('user_id', 36);
                $table->enum('sentiment', ['With', 'Against', 'Neutral', 'Unknown']);
                $table->text('notes')->nullable();
                $table->date('survey_date');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('voter_opinions');
    }
};
