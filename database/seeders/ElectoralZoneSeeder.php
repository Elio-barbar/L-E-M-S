<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ElectoralZoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $zones = [
            // Beirut - 2 zones (8 + 11 = 19 seats)
            ['name_en' => 'Beirut I', 'name_ar' => 'بيروت الأولى', 'code' => 'BEY1', 'seats_total' => 8],
            ['name_en' => 'Beirut II', 'name_ar' => 'بيروت الثانية', 'code' => 'BEY2', 'seats_total' => 11],

            // Mount Lebanon - 4 zones (8 + 8 + 6 + 13 = 35 seats)
            ['name_en' => 'Mount Lebanon I', 'name_ar' => 'جبل لبنان الأولى', 'code' => 'ML1', 'seats_total' => 8],
            ['name_en' => 'Mount Lebanon II', 'name_ar' => 'جبل لبنان الثانية', 'code' => 'ML2', 'seats_total' => 8],
            ['name_en' => 'Mount Lebanon III', 'name_ar' => 'جبل لبنان الثالثة', 'code' => 'ML3', 'seats_total' => 6],
            ['name_en' => 'Mount Lebanon IV', 'name_ar' => 'جبل لبنان الرابعة', 'code' => 'ML4', 'seats_total' => 13],

            // North - 3 zones (7 + 11 + 10 = 28 seats)
            ['name_en' => 'North I', 'name_ar' => 'الشمال الأولى', 'code' => 'AKK1', 'seats_total' => 7],
            ['name_en' => 'North II', 'name_ar' => 'الشمال الثانية', 'code' => 'NOR2', 'seats_total' => 11],
            ['name_en' => 'North III', 'name_ar' => 'الشمال الثالثة', 'code' => 'NOR3', 'seats_total' => 10],

            // Bekaa - 3 zones (7 + 6 + 10 = 23 seats)
            ['name_en' => 'Bekaa I', 'name_ar' => 'البقاع الأولى', 'code' => 'BQA1', 'seats_total' => 7],
            ['name_en' => 'Bekaa II', 'name_ar' => 'البقاع الثانية', 'code' => 'BQA2', 'seats_total' => 6],
            ['name_en' => 'Bekaa III', 'name_ar' => 'البقاع الثالثة', 'code' => 'BQA3', 'seats_total' => 10],

            // South - 3 zones (5 + 7 + 11 = 23 seats)
            ['name_en' => 'South I', 'name_ar' => 'الجنوب الأولى', 'code' => 'SOU1', 'seats_total' => 5],
            ['name_en' => 'South II', 'name_ar' => 'الجنوب الثانية', 'code' => 'SOU2', 'seats_total' => 7],
            ['name_en' => 'South III', 'name_ar' => 'الجنوب الثالثة', 'code' => 'SOU3', 'seats_total' => 11],
        ];

        foreach ($zones as $zone) {
            $exists = DB::table('electoral_zone')->where('code', $zone['code'])->exists();

            if (!$exists) {
                DB::table('electoral_zone')->insert([
                    'zone_id' => (string) Str::uuid(),
                    'name_en' => $zone['name_en'],
                    'name_ar' => $zone['name_ar'],
                    'code' => $zone['code'],
                    'seats_total' => $zone['seats_total'],
                    'diaspora_allowed' => false,
                ]);
            }
        }

        $this->command->info('Electoral Zones seeded successfully! Total seats: 128');
    }
}
