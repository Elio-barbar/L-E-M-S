<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Election;

class CampaignMaterialFactory extends Factory
{
    public function definition()
    {
        $election = Election::factory()->create();
        return [
            'material_id' => (string) Str::uuid(),
            'election_id' => $election->election_id,
            'subject_type' => $this->faker->randomElement(['Candidate','List','Party']),
            'subject_id' => (string) Str::uuid(),
            'type' => $this->faker->randomElement(['Poster','Flyer','Video','Social','Billboard']),
            'url_or_hash' => $this->faker->url(),
            'approved' => false,
        ];
    }
}
