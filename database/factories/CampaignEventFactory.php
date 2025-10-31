<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Election;

class CampaignEventFactory extends Factory
{
    public function definition()
    {
        $election = Election::factory()->create();
        return [
            'event_id' => (string) Str::uuid(),
            'election_id' => $election->election_id,
            'subject_type' => $this->faker->randomElement(['Candidate','List','Party']),
            'subject_id' => (string) Str::uuid(),
            'name' => $this->faker->sentence(4),
            // migration doesn't include description/attendees columns; keep payload minimal
            'start_ts' => $this->faker->dateTimeBetween('-1 month','+1 month'),
            'end_ts' => $this->faker->dateTimeBetween('+1 month','+2 months'),
            'venue' => $this->faker->address,
        ];
    }
}
