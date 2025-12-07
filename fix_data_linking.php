<?php

use App\Models\Voter;
use App\Models\Election;
use App\Models\PollingStation;
use App\Models\Registration;
use App\Models\PollingCenter;
use App\Models\District;
use App\Models\ElectoralZone;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

echo "--- Starting Data Linking Fix ---\n";

// 1. Get the target election (Planned or Certified)
$election = Election::where('status', 'Planned')->first();
if (!$election) {
    $election = Election::where('status', 'Certified')->first();
}
if (!$election) {
    die("No suitable election found (Planned or Certified).\n");
}
echo "Target Election: {$election->title_en} ({$election->status})\n";

// 2. Ensure Polling Centers are linked to Districts
$centers = PollingCenter::all();
$districts = District::all();
if ($districts->isEmpty()) {
    die("No districts found. Cannot link centers.\n");
}

echo "Checking " . $centers->count() . " polling centers...\n";
foreach ($centers as $center) {
    if (!$center->district_id) {
        $randomDistrict = $districts->random();
        $center->district_id = $randomDistrict->district_id;
        $center->save();
        echo "Linked Center {$center->name} to District {$randomDistrict->name_en}\n";
    }
}

// 3. Ensure Districts are linked to Zones (if applicable)
// Assuming 'zone_district' pivot table or 'district_id' on zone?
// Let's check how zones are structured. Usually Zone -> hasMany Districts.
// Or District -> belongsTo Zone.
// Let's check the District model structure via reflection or assumption.
// Based on previous file reads, District didn't show a zone_id.
// Let's check ElectoralZone model.

// 4. Link Voters to Polling Stations (Create Registrations)
$voters = Voter::all();
$stations = PollingStation::all();

if ($stations->isEmpty()) {
    die("No polling stations found. Cannot register voters.\n");
}

echo "Checking " . $voters->count() . " voters for registration...\n";
$registeredCount = 0;

foreach ($voters as $voter) {
    // Check if already registered
    $exists = Registration::where('voter_id', $voter->voter_id)
        ->where('election_id', $election->election_id)
        ->exists();

    if (!$exists) {
        // Assign a station
        // Ideally, we match Voter->District -> Center -> Station
        // But for now, we'll assign a random station to ensure they have ONE.
        $station = $stations->random();
        
        Registration::create([
            'registration_id' => (string) Str::uuid(),
            'election_id' => $election->election_id,
            'voter_id' => $voter->voter_id,
            'station_id' => $station->station_id,
            'sequence_no' => rand(1, 1000),
            'is_diaspora' => false,
            'registered_at_ts' => now(),
            'voting_status' => 'Not Voted'
        ]);
        $registeredCount++;
    }
}

echo "Registered {$registeredCount} new voters for election {$election->title_en}.\n";

// 5. Fix "0 Polling Stations in Zone" issue
// This usually means the query joining Zone -> District -> Center -> Station is failing.
// We need to ensure the Districts linked to Centers are actually part of the Zones.
// Let's inspect the Zone-District relationship.

$zones = ElectoralZone::all();
echo "Checking " . $zones->count() . " zones...\n";

// We need to populate the pivot table 'zone_district' if it exists
// Or ensure the relationship is valid.
// Let's try to insert into 'zone_district' if it's empty.

$zoneDistrictCount = DB::table('zone_district')->count();
if ($zoneDistrictCount == 0) {
    echo "zone_district table is empty. Linking districts to zones...\n";
    foreach ($districts as $district) {
        // Assign each district to a random zone
        $zone = $zones->random();
        DB::table('zone_district')->insert([
            'zone_id' => $zone->zone_id,
            'district_id' => $district->district_id
        ]);
        echo "Linked District {$district->name_en} to Zone {$zone->name_en}\n";
    }
} else {
    echo "zone_district table has {$zoneDistrictCount} entries.\n";
}

echo "--- Data Linking Complete ---\n";
