<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\District;

class PollingCenterFactory extends Factory
{
    public function definition()
    {
        $district = District::factory()->create();
        return [
            'center_id' => (string) Str::uuid(),
            'district_id' => $district->district_id,
            'code' => strtoupper($this->faker->bothify('C###')),
            'name' => $this->faker->company(),
            'address' => $this->faker->address(),
            'geo_lat' => $this->faker->latitude(),
            'geo_lng' => $this->faker->longitude(),
            'type' => 'Local',
            'capacity' => $this->faker->numberBetween(50,500),
            'contact_phone' => $this->faker->phoneNumber(),
        ];
    }
}
