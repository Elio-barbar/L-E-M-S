<?php
// Run with: php check_tables.php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== LEMS DATABASE TABLE STATUS ===" . PHP_EOL . PHP_EOL;

$tables = [
    // Security & Admin (6)
    'users', 'roles', 'permissions', 'model_has_roles', 
    'role_has_permissions', 'system_audit_logs',
    // Election System (44)
    'election', 'election_phase', 'governorate', 'district', 'city', 
    'electoral_zone', 'polling_center', 'polling_station', 'party', 
    'alliance', 'party_alliance', 'candidate', 'list', 'list_candidate', 
    'voter', 'voting_eligibility', 'registration', 'voter_opinion', 
    'staff', 'staff_assignment', 'delegate_accreditation', 'voting_machine', 
    'ballot', 'vote_batch', 'vote', 'count_record', 'results', 
    'result_history', 'result_audits', 'donor', 'donation', 
    'campaign_material', 'campaign_event', 'debate', 'debate_participant', 
    'media_report', 'survey', 'survey_result', 'complaint', 
    'adjudication', 'observer_mission', 'observer_accreditation', 
    'observer_report', 'notification'
];

$seeded = 0;
$empty = 0;
$missing = 0;

foreach (array_unique($tables) as $table) {
    try {
        $count = DB::table($table)->count();
        if ($count > 0) {
            echo "✅ {$table}: {$count} records" . PHP_EOL;
            $seeded++;
        } else {
            echo "❌ {$table}: 0 records (EXISTS BUT EMPTY)" . PHP_EOL;
            $empty++;
        }
    } catch (Exception $e) {
        echo "⚠️  {$table}: TABLE DOES NOT EXIST" . PHP_EOL;
        $missing++;
    }
}

echo PHP_EOL . "=== SUMMARY ===" . PHP_EOL;
echo "Seeded Tables: {$seeded}" . PHP_EOL;
echo "Empty Tables: {$empty}" . PHP_EOL;
echo "Missing Tables: {$missing}" . PHP_EOL;
echo "Total Checked: " . count(array_unique($tables)) . PHP_EOL;
