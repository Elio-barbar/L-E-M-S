<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Election;
use App\Models\Voter;
use App\Models\ElectoralZone;
use App\Models\District;

class VotingEligibilityFactory extends Factory
{
    public function definition()
    {
        // create or reuse related records so FK constraints are satisfied in tests
        $election = Election::factory()->create();
        $voter = Voter::factory()->create();
        // create an electoral zone (which will create a district via its factory)
        $zone = ElectoralZone::factory()->create();
        $district = District::find($zone->district_id) ?? District::factory()->create();

        return [
            'elig_id' => (string) Str::uuid(),
            'election_id' => $election->election_id,
            'voter_id' => $voter->voter_id,
            'zone_id' => $zone->zone_id,
            'district_id' => $district->district_id,
            'is_eligible' => $this->faker->boolean(),
            'reason' => $this->faker->sentence(),
            'assigned_by_rule_version' => null,
        ];
    }
}
