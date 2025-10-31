<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Election;
use App\Models\Donor;

class DonationFactory extends Factory
{
    public function definition()
    {
        $election = Election::factory()->create();
        $donor = Donor::factory()->create();

        return [
            'donation_id' => (string) Str::uuid(),
            'election_id' => $election->election_id,
            'donor_id' => $donor->donor_id,
            'candidate_id' => null,
            'list_id' => null,
            'party_id' => null,
            'amount' => $this->faker->randomFloat(2, 10, 10000),
            'currency' => 'USD',
            'method' => $this->faker->randomElement(['Cash','Bank','Online','InKind']),
            'date_received' => $this->faker->date(),
            'is_anonymous' => false,
            'compliance_status' => 'Pending',
            'notes' => $this->faker->sentence(),
        ];
    }
}
