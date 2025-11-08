<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * CRITICAL: Align complaint table exactly with LEMS-Antonio_Elio.sql schema
     * 
     * SQL Schema defines ONLY these fields:
     * - complaint_id, election_id, filed_by_type, filed_by_ref, station_id
     * - filed_ts, category, description, evidence_url, status, priority
     * 
     * Extra fields to remove:
     * - filed_by, complaint_type, complainant_name, complainant_contact
     * - evidence_details, created_at, updated_at
     * 
     * Also fix enum values to match SQL exactly
     */
    public function up(): void
    {
        Schema::table('complaint', function (Blueprint $table) {
            // Remove extra fields not in SQL schema
            if (Schema::hasColumn('complaint', 'filed_by')) {
                $table->dropForeign(['filed_by']);
                $table->dropColumn('filed_by');
            }
            if (Schema::hasColumn('complaint', 'complaint_type')) {
                $table->dropColumn('complaint_type');
            }
            if (Schema::hasColumn('complaint', 'complainant_name')) {
                $table->dropColumn('complainant_name');
            }
            if (Schema::hasColumn('complaint', 'complainant_contact')) {
                $table->dropColumn('complainant_contact');
            }
            if (Schema::hasColumn('complaint', 'evidence_details')) {
                $table->dropColumn('evidence_details');
            }
            if (Schema::hasColumn('complaint', 'created_at')) {
                $table->dropColumn('created_at');
            }
            if (Schema::hasColumn('complaint', 'updated_at')) {
                $table->dropColumn('updated_at');
            }
        });
        
        // Note: Enum values need to be fixed by recreating the migration file
        // Current DB has lowercase enums ('pending') but SQL requires capitalized ('Received')
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('complaint', function (Blueprint $table) {
            // Re-add dropped columns
            $table->string('filed_by', 36)->nullable();
            $table->foreign('filed_by')->references('id')->on('users')->onDelete('set null');
            $table->string('complaint_type', 100)->nullable();
            $table->string('complainant_name', 150)->nullable();
            $table->string('complainant_contact', 50)->nullable();
            $table->text('evidence_details')->nullable();
            $table->timestamps();
        });
    }
};
