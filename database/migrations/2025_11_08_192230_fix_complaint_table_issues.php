<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * CRITICAL FIX: Fix complaint table issues
     * 
     * Issues:
     * 1. json('evidence') field - violates no-JSON policy
     * 2. Duplicate fields: station_id AND polling_station_id (both reference same)
     * 3. Duplicate field: filed_ts AND filed_at (both timestamps)
     * 4. Duplicate enum values in status: 'pending' vs 'Received', etc.
     * 5. Duplicate enum values in priority: 'low' vs 'Low', etc.
     * 
     * Per LEMS-Antonio_Elio.sql:
     * - Keep station_id (not polling_station_id)
     * - Keep filed_ts (not filed_at)
     * - Status enum: 'Received', 'UnderReview', 'Resolved', 'Escalated'
     * - Priority enum: 'Low', 'Medium', 'High', 'Critical'
     */
    public function up(): void
    {
        Schema::table('complaint', function (Blueprint $table) {
            // 1. Drop JSON field (evidence_details already exists as TEXT)
            if (Schema::hasColumn('complaint', 'evidence')) {
                $table->dropColumn('evidence');
            }
            
            // 2. Drop duplicate station field (keep station_id per SQL schema)
            if (Schema::hasColumn('complaint', 'polling_station_id')) {
                $table->dropForeign(['polling_station_id']);
                $table->dropColumn('polling_station_id');
            }
            
            // 3. Drop duplicate timestamp field (keep filed_ts per SQL schema)
            if (Schema::hasColumn('complaint', 'filed_at')) {
                $table->dropColumn('filed_at');
            }
        });
        
        // Note: Enum duplicate values need to be fixed by recreating the column
        // This requires data migration if there are existing records
        // For now, we'll document this and fix in the base migration file
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('complaint', function (Blueprint $table) {
            // Re-add dropped columns
            $table->json('evidence')->nullable();
            $table->string('polling_station_id', 36)->nullable();
            $table->foreign('polling_station_id')->references('station_id')->on('polling_station')->onDelete('set null');
            $table->timestamp('filed_at')->nullable();
        });
    }
};
