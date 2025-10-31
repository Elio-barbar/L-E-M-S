<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CandidateFactory extends Factory
{
    public function definition()
    {
        return [
            'candidate_id' => (string) Str::uuid(),
            'national_id' => 'NID'.rand(10000,99999),
            'full_name_ar' => 'مرشح اختبار',
            'full_name_en' => $this->faker->name(),
            'dob' => $this->faker->date(),
            'gender' => $this->faker->randomElement(['M','F','Other']),
            'religion_community' => $this->faker->word(),
            'bio' => $this->faker->paragraph(),
            'photo_url' => null,
            'occupation' => $this->faker->jobTitle(),
            'education' => null,
            'contact_email' => $this->faker->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'website' => null,
            'status' => 'Approved',
        ];
    }
}
