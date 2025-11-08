<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * CRITICAL SECURITY FIX: Remove JSON fields to comply with no-JSON policy
     * 
     * JSON fields being removed:
     * - observer_report: findings_json, scorecards_json → Changed to TEXT fields (summary)
     * - notification: stats_json → Changed to TEXT field
     * - complaint: evidence → Changed to TEXT (JSON string if needed for compatibility)
     * - adjudication: actions_taken → Changed to TEXT
     * 
     * Note: system_audit_logs and activity_log are Laravel packages (Telescope/Spatie) - kept as-is
     */
    public function up(): void
    {
        // Fix observer_report table
        if (Schema::hasTable('observer_report')) {
            Schema::table('observer_report', function (Blueprint $table) {
                $table->dropColumn(['findings_json', 'scorecards_json']);
            });
            Schema::table('observer_report', function (Blueprint $table) {
                $table->text('summary')->nullable()->after('submitted_ts')->comment('Report summary/findings');
            });
        }

        // Fix notification table
        if (Schema::hasTable('notification')) {
            Schema::table('notification', function (Blueprint $table) {
                $table->dropColumn('stats_json');
            });
            Schema::table('notification', function (Blueprint $table) {
                $table->integer('delivered_count')->default(0)->after('status');
                $table->integer('failed_count')->default(0)->after('delivered_count');
                $table->text('delivery_notes')->nullable()->after('failed_count');
            });
        }

        // Fix complaint table
        if (Schema::hasTable('complaint')) {
            Schema::table('complaint', function (Blueprint $table) {
                $table->dropColumn('evidence');
            });
            Schema::table('complaint', function (Blueprint $table) {
                $table->text('evidence_details')->nullable()->after('evidence_url')->comment('Additional evidence description');
            });
        }

        // Fix adjudication table
        if (Schema::hasTable('adjudication')) {
            Schema::table('adjudication', function (Blueprint $table) {
                $table->dropColumn('actions_taken');
            });
            Schema::table('adjudication', function (Blueprint $table) {
                $table->text('actions_description')->nullable()->after('notes')->comment('Actions taken description');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse observer_report
        if (Schema::hasTable('observer_report')) {
            Schema::table('observer_report', function (Blueprint $table) {
                $table->dropColumn('summary');
            });
            Schema::table('observer_report', function (Blueprint $table) {
                $table->json('findings_json')->nullable();
                $table->json('scorecards_json')->nullable();
            });
        }

        // Reverse notification
        if (Schema::hasTable('notification')) {
            Schema::table('notification', function (Blueprint $table) {
                $table->dropColumn(['delivered_count', 'failed_count', 'delivery_notes']);
            });
            Schema::table('notification', function (Blueprint $table) {
                $table->json('stats_json')->nullable();
            });
        }

        // Reverse complaint
        if (Schema::hasTable('complaint')) {
            Schema::table('complaint', function (Blueprint $table) {
                $table->dropColumn('evidence_details');
            });
            Schema::table('complaint', function (Blueprint $table) {
                $table->json('evidence')->nullable();
            });
        }

        // Reverse adjudication
        if (Schema::hasTable('adjudication')) {
            Schema::table('adjudication', function (Blueprint $table) {
                $table->dropColumn('actions_description');
            });
            Schema::table('adjudication', function (Blueprint $table) {
                $table->json('actions_taken')->nullable();
            });
        }
    }
};
