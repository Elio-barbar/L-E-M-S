<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'party_id')) {
            Schema::table('users', function (Blueprint $table) {
                // Add party_id as a nullable UUID/char(36). We avoid adding a strict
                // foreign key here to prevent cross-engine/charset issues during
                // migrations in different environments (MySQL vs SQLite).
                $table->string('party_id', 36)->nullable()->after('password');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'party_id')) {
            Schema::table('users', function (Blueprint $table) {
                // Drop the column if present. No foreign key was created above.
                $table->dropColumn('party_id');
            });
        }
    }
};
