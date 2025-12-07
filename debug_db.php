<?php

use App\Models\Election;
use App\Models\Voter;

echo "--- Elections ---\n";
$elections = Election::all();
if ($elections->isEmpty()) {
    echo "No elections found.\n";
} else {
    foreach ($elections as $e) {
        echo "ID: {$e->election_id}, Status: '{$e->status}', Date: {$e->election_date}\n";
    }
}

echo "\n--- Voters (First 5) ---\n";
$voters = Voter::take(5)->get();
if ($voters->isEmpty()) {
    echo "No voters found.\n";
} else {
    foreach ($voters as $v) {
        echo "ID: {$v->voter_id}, National ID: {$v->national_id}, Name: {$v->full_name_en}\n";
    }
}
