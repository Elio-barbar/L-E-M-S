<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Election;
use App\Models\ListEntity;

class DelegateAccreditationFactory extends Factory
{
    public function definition()
    {
        $election = Election::factory()->create();
        $list = ListEntity::factory()->create(['election_id' => $election->election_id]);

        return [
            'acc_id' => (string) Str::uuid(),
            'election_id' => $election->election_id,
            'list_id' => $list->list_id,
            'issuing_auth' => $this->faker->company(),
            'badge_no' => strtoupper($this->faker->bothify('B###')),
            'valid_from' => now(),
            'valid_to' => now()->addDays(30),
        ];
    }
}
