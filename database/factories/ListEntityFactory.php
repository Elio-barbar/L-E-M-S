<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ListEntityFactory extends Factory
{
    public function definition()
    {
        return [
            'list_id' => (string) Str::uuid(),
            'election_id' => (string) Str::uuid(),
            'zone_id' => (string) Str::uuid(),
            'name' => $this->faker->company(),
            'slogan' => $this->faker->catchPhrase(),
            'list_no' => $this->faker->numberBetween(1,100),
            'party_id' => null,
            'alliance_id' => null,
            'submitting_agent_name' => $this->faker->name(),
            'deposit_receipt_no' => null,
            'approved' => false,
        ];
    }
}
