<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * CRITICAL FIX: Remove duplicate adjudications table
     * 
     * Problem: Two adjudication tables exist:
     * 1. adjudications (plural) - has JSON field, wrong schema
     * 2. adjudication (singular) - matches SQL schema, correct
     * 
     * Solution: Drop adjudications table, keep adjudication (matches LEMS-Antonio_Elio.sql)
     */
    public function up(): void
    {
        // Drop the incorrect adjudications table (plural, has JSON)
        if (Schema::hasTable('adjudications')) {
            Schema::dropIfExists('adjudications');
        }
        
        // Ensure adjudication table matches SQL schema (already created by 2025_10_31_174650)
        // No changes needed - it's correct
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This cannot be fully reversed as we're fixing a duplicate
        // If rollback is needed, the adjudications table would need to be recreated
    }
};
