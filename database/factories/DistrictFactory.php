<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Governorate;

class DistrictFactory extends Factory
{
    public function definition()
    {
        $gov = Governorate::factory()->create();
        return [
            'district_id' => (string) Str::uuid(),
            'gov_id' => $gov->gov_id,
            'code' => strtoupper($this->faker->unique()->bothify('D###')),
            'name_ar' => $this->faker->city(),
            'name_en' => $this->faker->city(),
        ];
    }
}
