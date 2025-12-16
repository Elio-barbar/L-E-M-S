<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * For SQLite: We convert the enum to a simple string since SQLite doesn't properly support enums.
     * This allows any sentiment value to be stored.
     */
    public function up(): void
    {
        // SQLite doesn't support ALTER COLUMN, so we use a workaround
        // 1. Create temp table with new schema
        // 2. Copy data
        // 3. Drop old table
        // 4. Rename temp to original

        // First, normalize existing data with old values to placeholder
        DB::table('voter_opinion')->where('sentiment', 'With')->update(['sentiment' => 'positive']);
        DB::table('voter_opinion')->where('sentiment', 'Against')->update(['sentiment' => 'negative']);
        DB::table('voter_opinion')->where('sentiment', 'Neutral')->update(['sentiment' => 'undecided']);

        // For SQLite, the safest approach is to recreate the table
        if (config('database.default') === 'sqlite') {
            // SQLite requires table recreation to change column type
            DB::statement('PRAGMA foreign_keys = OFF');
            
            // Create new table with TEXT sentiment
            DB::statement("
                CREATE TABLE voter_opinion_new (
                    opinion_id TEXT PRIMARY KEY,
                    voter_id TEXT NOT NULL,
                    election_id TEXT,
                    subject_type TEXT CHECK(subject_type IN ('Candidate', 'List', 'Party')) NOT NULL,
                    subject_id TEXT NOT NULL,
                    sentiment TEXT NOT NULL,
                    survey_date TEXT,
                    notes TEXT,
                    recorded_by TEXT,
                    created_at TEXT,
                    updated_at TEXT
                )
            ");

            // Copy data
            DB::statement("
                INSERT INTO voter_opinion_new 
                SELECT opinion_id, voter_id, election_id, subject_type, subject_id, sentiment, survey_date, notes, recorded_by, created_at, updated_at
                FROM voter_opinion
            ");

            // Drop old table
            DB::statement('DROP TABLE voter_opinion');

            // Rename new table
            DB::statement('ALTER TABLE voter_opinion_new RENAME TO voter_opinion');

            // Recreate foreign key indexes (SQLite doesn't enforce FK by default)
            DB::statement('CREATE INDEX idx_voter_opinion_voter ON voter_opinion(voter_id)');
            DB::statement('CREATE INDEX idx_voter_opinion_election ON voter_opinion(election_id)');

            DB::statement('PRAGMA foreign_keys = ON');
        } else {
            // For MySQL/PostgreSQL, we can modify the column directly
            Schema::table('voter_opinion', function (Blueprint $table) {
                $table->string('sentiment', 50)->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverting would require the original enum values - not recommended
    }
};
