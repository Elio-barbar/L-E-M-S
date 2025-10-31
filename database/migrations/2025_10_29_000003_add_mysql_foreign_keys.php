<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Only attempt to add strict foreign keys on MySQL to avoid SQLite test failures
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        // Use raw ALTER TABLE statements wrapped in try/catch so failure to add a FK
        // (due to engine/charset/type mismatch) doesn't abort the migration run.
        if (Schema::hasTable('users') && Schema::hasTable('party') && Schema::hasColumn('users', 'party_id')) {
            try {
                DB::statement("ALTER TABLE `users` ADD CONSTRAINT `users_party_id_foreign` FOREIGN KEY (`party_id`) REFERENCES `party` (`party_id`) ON DELETE SET NULL");
            } catch (\Throwable $e) {
                // log or ignore - FK couldn't be created in this environment
            }
        }

        if (Schema::hasTable('voter_opinions')) {
            if (Schema::hasTable('voter') && Schema::hasColumn('voter_opinions', 'voter_id')) {
                try {
                    DB::statement("ALTER TABLE `voter_opinions` ADD CONSTRAINT `voter_opinions_voter_id_foreign` FOREIGN KEY (`voter_id`) REFERENCES `voter` (`voter_id`) ON DELETE CASCADE");
                } catch (\Throwable $e) {
                }
            }

            if (Schema::hasTable('party') && Schema::hasColumn('voter_opinions', 'party_id')) {
                try {
                    DB::statement("ALTER TABLE `voter_opinions` ADD CONSTRAINT `voter_opinions_party_id_foreign` FOREIGN KEY (`party_id`) REFERENCES `party` (`party_id`) ON DELETE CASCADE");
                } catch (\Throwable $e) {
                }
            }
        }

        // Add foreign keys for lists and list candidates in MySQL only
        if (Schema::hasTable('list')) {
            try {
                DB::statement("ALTER TABLE `list` ADD CONSTRAINT `list_election_id_foreign` FOREIGN KEY (`election_id`) REFERENCES `election` (`election_id`) ON DELETE CASCADE");
            } catch (\Throwable $e) {}

            try {
                DB::statement("ALTER TABLE `list` ADD CONSTRAINT `list_zone_id_foreign` FOREIGN KEY (`zone_id`) REFERENCES `electoral_zone` (`zone_id`) ON DELETE RESTRICT");
            } catch (\Throwable $e) {}

            try {
                DB::statement("ALTER TABLE `list` ADD CONSTRAINT `list_party_id_foreign` FOREIGN KEY (`party_id`) REFERENCES `party` (`party_id`) ON DELETE SET NULL");
            } catch (\Throwable $e) {}

            try {
                DB::statement("ALTER TABLE `list` ADD CONSTRAINT `list_alliance_id_foreign` FOREIGN KEY (`alliance_id`) REFERENCES `alliance` (`alliance_id`) ON DELETE SET NULL");
            } catch (\Throwable $e) {}
        }

        if (Schema::hasTable('list_candidate')) {
            try {
                DB::statement("ALTER TABLE `list_candidate` ADD CONSTRAINT `list_candidate_list_id_foreign` FOREIGN KEY (`list_id`) REFERENCES `list` (`list_id`) ON DELETE CASCADE");
            } catch (\Throwable $e) {}

            try {
                DB::statement("ALTER TABLE `list_candidate` ADD CONSTRAINT `list_candidate_candidate_id_foreign` FOREIGN KEY (`candidate_id`) REFERENCES `candidate` (`candidate_id`) ON DELETE RESTRICT");
            } catch (\Throwable $e) {}
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'party_id')) {
            Schema::table('users', function (Blueprint $table) {
                try { $table->dropForeign(['party_id']); } catch (\Exception $e) {}
            });
        }

        if (Schema::hasTable('voter_opinions')) {
            Schema::table('voter_opinions', function (Blueprint $table) {
                try { $table->dropForeign(['voter_id']); } catch (\Exception $e) {}
                try { $table->dropForeign(['party_id']); } catch (\Exception $e) {}
            });
        }
    }
};
