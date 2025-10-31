<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\PollingCenter;

class PollingStationFactory extends Factory
{
    public function definition()
    {
        $center = PollingCenter::factory()->create();
        return [
            'station_id' => (string) Str::uuid(),
            'center_id' => $center->center_id,
            'code' => strtoupper($this->faker->bothify('S###')),
            'station_no' => $this->faker->numberBetween(1,50),
            'capacity' => $this->faker->numberBetween(20,200),
            'accessibility' => $this->faker->boolean(20),
        ];
    }
}
