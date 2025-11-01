<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

echo "Generating result audits data...\n\n";

$existing = DB::table('result_audits')->count();
if ($existing > 0) {
    echo "⚠️  Result audits already exist ({$existing} records). Skipping...\n";
    exit(0);
}

DB::statement('PRAGMA foreign_keys = OFF;');

$elections = DB::table('election')->get();
$zones = DB::table('electoral_zone')->take(5)->get();
$admin = DB::table('users')->first();

$auditCount = 0;
$statuses = ['passed', 'passed', 'passed', 'in_progress', 'failed'];
$findings = [
    'passed' => 'All vote counts verified. No discrepancies found.',
    'in_progress' => 'Manual recount in progress for selected stations.',
    'failed' => 'Discrepancy found: Count record does not match ballot box inventory.',
];

foreach ($elections as $election) {
    foreach ($zones as $zone) {
        $status = $statuses[array_rand($statuses)];
        
        DB::table('result_audits')->insert([
            'id' => (string) Str::uuid(),
            'election_id' => $election->election_id,
            'electoral_zone_id' => $zone->zone_id,
            'audited_by' => $admin->id,
            'audit_status' => $status,
            'findings' => $findings[$status] ?? null,
            'discrepancies' => $status === 'failed' ? json_encode([
                'total_votes_expected' => 7500,
                'total_votes_counted' => 7350,
                'variance' => 150
            ]) : null,
            'audit_started_at' => $status !== 'pending' ? now()->subDays(5) : null,
            'audit_completed_at' => $status === 'passed' || $status === 'failed' ? now()->subDays(1) : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        $auditCount++;
    }
}

DB::statement('PRAGMA foreign_keys = ON;');

echo "✅ Created {$auditCount} result audits\n";
echo "Total audits in DB: " . DB::table('result_audits')->count() . "\n";
