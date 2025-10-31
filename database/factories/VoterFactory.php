<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class VoterFactory extends Factory
{
    public function definition()
    {
        return [
            'voter_id' => (string) Str::uuid(),
            'national_id' => 'NID'.rand(10000,99999),
            'full_name_ar' => 'ناخب اختبار',
            'full_name_en' => $this->faker->name(),
            'dob' => $this->faker->date(),
            'gender' => $this->faker->randomElement(['M','F','Other']),
            'religion_community' => $this->faker->word(),
            'domicile_district_code' => null,
            'diaspora_country' => null,
            'disability' => false,
            'preferred_lang' => 'ar',
            'phone' => $this->faker->phoneNumber(),
        ];
    }
}
