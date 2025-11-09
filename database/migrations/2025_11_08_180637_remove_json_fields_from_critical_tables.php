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
     * 
     * Note: adjudication table doesn't have actions_taken column - it was never created
     * Note: system_audit_logs and activity_log are Laravel packages (Telescope/Spatie) - kept as-is
     */
    public function up(): void
    {
        // Fix observer_report table
        if (Schema::hasTable('observer_report')) {
            Schema::table('observer_report', function (Blueprint $table) {
                if (Schema::hasColumn('observer_report', 'findings_json')) {
                    $table->dropColumn('findings_json');
                }
                if (Schema::hasColumn('observer_report', 'scorecards_json')) {
                    $table->dropColumn('scorecards_json');
                }
            });
            Schema::table('observer_report', function (Blueprint $table) {
                if (!Schema::hasColumn('observer_report', 'summary')) {
                    $table->text('summary')->nullable()->after('submitted_ts')->comment('Report summary/findings');
                }
            });
        }

        // Fix notification table
        if (Schema::hasTable('notification')) {
            Schema::table('notification', function (Blueprint $table) {
                if (Schema::hasColumn('notification', 'stats_json')) {
                    $table->dropColumn('stats_json');
                }
            });
            Schema::table('notification', function (Blueprint $table) {
                if (!Schema::hasColumn('notification', 'delivered_count')) {
                    $table->integer('delivered_count')->default(0)->after('status');
                }
                if (!Schema::hasColumn('notification', 'failed_count')) {
                    $table->integer('failed_count')->default(0)->after('delivered_count');
                }
                if (!Schema::hasColumn('notification', 'delivery_notes')) {
                    $table->text('delivery_notes')->nullable()->after('failed_count');
                }
            });
        }

        // Fix complaint table
        if (Schema::hasTable('complaint')) {
            Schema::table('complaint', function (Blueprint $table) {
                if (Schema::hasColumn('complaint', 'evidence')) {
                    $table->dropColumn('evidence');
                }
            });
            Schema::table('complaint', function (Blueprint $table) {
                if (!Schema::hasColumn('complaint', 'evidence_details')) {
                    $table->text('evidence_details')->nullable()->after('evidence_url')->comment('Additional evidence description');
                }
            });
        }

        // adjudication table doesn't have actions_taken column - skip it
        // The table only has: adj_id, complaint_id, body, decision, decision_ts, notes, attachments_url
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse observer_report
        if (Schema::hasTable('observer_report')) {
            Schema::table('observer_report', function (Blueprint $table) {
                if (Schema::hasColumn('observer_report', 'summary')) {
                    $table->dropColumn('summary');
                }
            });
            Schema::table('observer_report', function (Blueprint $table) {
                if (!Schema::hasColumn('observer_report', 'findings_json')) {
                    $table->json('findings_json')->nullable();
                }
                if (!Schema::hasColumn('observer_report', 'scorecards_json')) {
                    $table->json('scorecards_json')->nullable();
                }
            });
        }

        // Reverse notification
        if (Schema::hasTable('notification')) {
            Schema::table('notification', function (Blueprint $table) {
                if (Schema::hasColumn('notification', 'delivered_count')) {
                    $table->dropColumn('delivered_count');
                }
                if (Schema::hasColumn('notification', 'failed_count')) {
                    $table->dropColumn('failed_count');
                }
                if (Schema::hasColumn('notification', 'delivery_notes')) {
                    $table->dropColumn('delivery_notes');
                }
            });
            Schema::table('notification', function (Blueprint $table) {
                if (!Schema::hasColumn('notification', 'stats_json')) {
                    $table->json('stats_json')->nullable();
                }
            });
        }

        // Reverse complaint
        if (Schema::hasTable('complaint')) {
            Schema::table('complaint', function (Blueprint $table) {
                if (Schema::hasColumn('complaint', 'evidence_details')) {
                    $table->dropColumn('evidence_details');
                }
            });
            Schema::table('complaint', function (Blueprint $table) {
                if (!Schema::hasColumn('complaint', 'evidence')) {
                    $table->json('evidence')->nullable();
                }
            });
        }

        // adjudication table - no changes to reverse
    }
};
