<?php

namespace App\Http\Controllers\API\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voter;
use App\Models\VoterOpinion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class AdminController extends Controller
{
    /**
     * Seed realistic party data for demo purposes
     */
    public function seedPartyData(Request $request)
    {
        $faker = Faker::create();
        
        // Target sentiments distribution
        $sentiments = [
            'Strong Support' => 20,
            'Support' => 25,
            'Leaning' => 15,
            'Undecided' => 20,
            'Opposed' => 10,
            'Strong Opposition' => 5,
            'Unknown' => 5
        ];

        // Fetch voters
        $voters = Voter::limit(500)->get(); // Limit to 500 for speed
        if ($voters->isEmpty()) {
            return response()->json(['message' => 'No voters found.'], 404);
        }

        // Assume we adhere to the first party we find or user provided ID
        // For demo, we attach to the logged in user's party
        $user = $request->user();
        if (!$user->party_id) {
            return response()->json(['message' => 'User does not belong to a party'], 400);
        }

        $partyId = $user->party_id;
        $electionId = $voters->first()->election_id; // Assume voters belong to one election logic or similar

        $count = 0;
        
        foreach ($voters as $voter) {
            // Determine sentiment based on probability
            $rand = rand(1, 100);
            $current = 0;
            $selectedSentiment = 'Undecided';
            
            foreach ($sentiments as $sentiment => $chance) {
                $current += $chance;
                if ($rand <= $current) {
                    $selectedSentiment = $sentiment;
                    break;
                }
            }

            // Create or update opinion
            VoterOpinion::updateOrCreate(
                [
                    'voter_id' => $voter->voter_id,
                    'subject_type' => 'Party',
                    'subject_id' => $partyId,
                ],
                [
                    'election_id' => $electionId ?? \Ramsey\Uuid\Uuid::uuid4()->toString(), // Fallback
                    'sentiment' => $selectedSentiment,
                    'notes' => $faker->sentence(),
                    'survey_date' => $faker->dateTimeBetween('-30 days', 'now'),
                    'recorded_by' => $user->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
            $count++;
        }

        return response()->json(['success' => true, 'message' => "Seeded $count voter opinions"]);
    }
}
