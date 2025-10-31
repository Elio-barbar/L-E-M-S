<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
class ElectoralZoneFactory extends Factory
{
    public function definition()
    {
        return [
            'zone_id' => (string) Str::uuid(),
            'code' => strtoupper($this->faker->unique()->bothify('Z###')),
            'name_ar' => $this->faker->city(),
            'name_en' => $this->faker->city(),
            'seats_total' => $this->faker->numberBetween(1,10),
            'seats_by_community_json' => null,
            'diaspora_allowed' => false,
        ];
    }
}
