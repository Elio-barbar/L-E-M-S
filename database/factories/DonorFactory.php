<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class DonorFactory extends Factory
{
    public function definition()
    {
        return [
            'donor_id' => (string) Str::uuid(),
            'type' => $this->faker->randomElement(['Person','Org']),
            'name' => $this->faker->company(),
            'nat_id_or_regno' => $this->faker->bothify('ID####'),
            'country' => $this->faker->country(),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->safeEmail(),
        ];
    }
}
