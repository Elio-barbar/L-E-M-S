<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class StaffFactory extends Factory
{
    public function definition()
    {
        return [
            'staff_id' => (string) Str::uuid(),
            'national_id' => 'NID'.rand(10000,99999),
            'full_name' => $this->faker->name(),
            'role_type' => $this->faker->randomElement(['Manager','Clerk','Security','IT']),
            'trainings_json' => null,
            'contact_phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->safeEmail(),
        ];
    }
}
