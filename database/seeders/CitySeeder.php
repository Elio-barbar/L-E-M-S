<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        // Get districts
        $districts = DB::table('district')->get();
        
        if ($districts->count() === 0) {
            $this->command->error('Districts must be seeded first!');
            return;
        }

        // Simple approach: Create 2-3 cities per district
        $cityCount = 0;
        
        foreach ($districts as $index => $district) {
            // Create 2 cities per district
            for ($i = 1; $i <= 2; $i++) {
                $cityNameEn = $district->name_en . ' - City ' . $i;
                
                $exists = DB::table('city')->where('name_en', $cityNameEn)->exists();

                if (!$exists) {
                    DB::table('city')->insert([
                        'city_id' => (string) Str::uuid(),
                        'district_id' => $district->district_id,
                        'name_ar' => $district->name_ar . ' - مدينة ' . $i,
                        'name_en' => $cityNameEn,
                        'is_capital' => $i === 1 && $index < 5, // First 5 districts have capital cities
                    ]);
                    $cityCount++;
                }
            }
        }

        $this->command->info("Created {$cityCount} cities successfully!");
    }
}
