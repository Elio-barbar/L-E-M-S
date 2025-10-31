<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

return new class extends Migration
{
    /**
     * Run the migrations.
     * This migration imports the SQL file located at plan/lebanon_election_schema_mysql.sql
     * Note: It assumes the DB user has privileges to create databases. If not, create the database
     * manually and adjust .env accordingly.
     *
     * @return void
     */
    public function up(): void
    {
        $path = base_path('plan/lebanon_election_schema_mysql.sql');
        if (!File::exists($path)) {
            throw new \RuntimeException('SQL schema file not found: ' . $path);
        }

        // If the core table already exists, assume schema has been imported and skip to avoid errors
        try {
            if (DB::getSchemaBuilder()->hasTable('election')) {
                // Use output to let developer know we skipped import
                echo "Skipping import: 'election' table already exists.\n";
                return;
            }
        } catch (\Exception $e) {
            // If getSchemaBuilder fails for any reason, proceed with import and let DB report errors
        }

        $sql = File::get($path);

        // Execute the SQL file contents in one go. The file contains CREATE DATABASE/USE and all table DDL.
        DB::unprepared($sql);
    }

    /**
     * Reverse the migrations.
     * This attempts to drop the database created by the script. Use with care.
     *
     * @return void
     */
    public function down(): void
    {
        // Attempt to drop the database if it was created by the SQL. This requires privileges.
        try {
            DB::statement('DROP DATABASE IF EXISTS election_mgmt');
        } catch (\Exception $e) {
            // If we cannot drop the DB, ignore to avoid breaking rollback in restricted environments.
        }
    }
};
