<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ElectionFactory extends Factory
{
    public function definition()
    {
        $date = $this->faker->date();
        return [
            'election_id' => (string) Str::uuid(),
            'code' => strtoupper($this->faker->lexify('EL??')) . rand(1,99),
            'name' => $this->faker->sentence(3),
            'type' => 'Parliamentary',
            'decree_no' => null,
            'announcement_date' => $date,
            'election_date' => $date,
            'start_time' => '08:00:00',
            'end_time' => '18:00:00',
            'status' => 'Planned',
            'law_version' => '1.0',
            'notes' => null,
        ];
    }
}
