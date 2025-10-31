<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class GovernorateFactory extends Factory
{
    public function definition()
    {
        return [
            'gov_id' => (string) Str::uuid(),
            'code' => strtoupper($this->faker->lexify('??')),
            'name_ar' => $this->faker->city(),
            'name_en' => $this->faker->city(),
        ];
    }
}
