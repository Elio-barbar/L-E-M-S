<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

echo "Generating results data...\n\n";

// Check if results already exist
$existing = DB::table('results')->count();
if ($existing > 0) {
    echo "⚠️  Results already exist ({$existing} records). Skipping...\n";
    exit(0);
}

// Disable foreign key checks temporarily for SQLite
DB::statement('PRAGMA foreign_keys = OFF;');

$elections = DB::table('election')->get();
echo "Found " . $elections->count() . " elections\n";

$resultCount = 0;

// Get all zones (they're not election-specific in current data model)
$allZones = DB::table('electoral_zone')->get();
echo "Found " . $allZones->count() . " electoral zones total\n\n";

foreach ($elections as $election) {
    echo "Processing election: {$election->name}\n";
    
    // Get lists for this election
    $lists = DB::table('list')
        ->where('election_id', $election->election_id)
        ->where('approved', true)
        ->get();
    
    echo "  Found " . $lists->count() . " approved lists\n";
    
    if ($lists->count() === 0) {
        echo "  Skipping (no lists)\n\n";
        continue;
    }
    
    // Generate results for first 5 zones for this election
    $zonesToUse = $allZones->take(5);
    
    foreach ($zonesToUse as $zone) {
        echo "    Zone: {$zone->name_en}\n";
        
        foreach ($lists as $i => $list) {
            $votes = rand(500, 2000);
            $percentage = rand(5, 30);
            
            DB::table('results')->insert([
                'id' => (string) Str::uuid(),
                'election_id' => $election->election_id,
                'electoral_zone_id' => $zone->zone_id,
                'list_id' => $list->list_id,
                'candidate_id' => null,
                'total_votes' => $votes,
                'preferential_votes' => 0,
                'vote_percentage' => $percentage,
                'seats_won' => $i < 2 ? 1 : 0,
                'rank' => $i + 1,
                'is_winner' => $i < 2,
                'is_published' => true,
                'published_at' => now(),
                'notes' => $i < 2 ? 'Winner' : 'Runner-up',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            $resultCount++;
        }
    }
}

// Re-enable foreign key checks
DB::statement('PRAGMA foreign_keys = ON;');

echo "\n✅ Created {$resultCount} results\n";
echo "Total results in DB: " . DB::table('results')->count() . "\n";
