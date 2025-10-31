<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class RegistrationFactory extends Factory
{
    public function definition()
    {
        return [
            'registration_id' => (string) Str::uuid(),
            'election_id' => (string) Str::uuid(),
            'voter_id' => (string) Str::uuid(),
            'station_id' => (string) Str::uuid(),
            'sequence_no' => $this->faker->numberBetween(1,500),
            'registered_at_ts' => $this->faker->dateTime()->format('Y-m-d H:i:s'),
        ];
    }
}
