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
            // Beirut - 3 zones
            ['name_en' => 'Beirut I', 'name_ar' => 'بيروت الأولى', 'code' => 'BEY-I', 'seats_total' => 5],
            ['name_en' => 'Beirut II', 'name_ar' => 'بيروت الثانية', 'code' => 'BEY-II', 'seats_total' => 5],
            ['name_en' => 'Beirut III', 'name_ar' => 'بيروت الثالثة', 'code' => 'BEY-III', 'seats_total' => 5],

            // Mount Lebanon - 5 zones
            ['name_en' => 'Metn', 'name_ar' => 'المتن', 'code' => 'ML-MET', 'seats_total' => 8],
            ['name_en' => 'Baabda', 'name_ar' => 'بعبدا', 'code' => 'ML-BAA', 'seats_total' => 6],
            ['name_en' => 'Aley', 'name_ar' => 'عاليه', 'code' => 'ML-ALY', 'seats_total' => 5],
            ['name_en' => 'Chouf', 'name_ar' => 'الشوف', 'code' => 'ML-CHO', 'seats_total' => 8],
            ['name_en' => 'Keserwan-Jbeil', 'name_ar' => 'كسروان-جبيل', 'code' => 'ML-KES', 'seats_total' => 7],

            // North Lebanon - 6 zones
            ['name_en' => 'Tripoli', 'name_ar' => 'طرابلس', 'code' => 'NL-TRP', 'seats_total' => 8],
            ['name_en' => 'Zgharta', 'name_ar' => 'زغرتا', 'code' => 'NL-ZGH', 'seats_total' => 3],
            ['name_en' => 'Koura', 'name_ar' => 'الكورة', 'code' => 'NL-KOR', 'seats_total' => 3],
            ['name_en' => 'Bsharri', 'name_ar' => 'بشري', 'code' => 'NL-BSH', 'seats_total' => 2],
            ['name_en' => 'Batroun', 'name_ar' => 'البترون', 'code' => 'NL-BAT', 'seats_total' => 2],
            ['name_en' => 'Minieh-Danniyeh', 'name_ar' => 'المنية-الضنية', 'code' => 'NL-MIN', 'seats_total' => 3],

            // South Lebanon - 3 zones
            ['name_en' => 'Sidon', 'name_ar' => 'صيدا', 'code' => 'SL-SID', 'seats_total' => 5],
            ['name_en' => 'Tyre', 'name_ar' => 'صور', 'code' => 'SL-TYR', 'seats_total' => 5],
            ['name_en' => 'Jezzine', 'name_ar' => 'جزين', 'code' => 'SL-JEZ', 'seats_total' => 2],

            // Beqaa - 2 zones
            ['name_en' => 'Zahle', 'name_ar' => 'زحلة', 'code' => 'BQ-ZAH', 'seats_total' => 7],
            ['name_en' => 'West Beqaa-Rachaya', 'name_ar' => 'البقاع الغربي-راشيا', 'code' => 'BQ-WES', 'seats_total' => 6],
        ];

        foreach ($zones as $zone) {
            DB::table('electoral_zone')->insert([
                'zone_id' => (string) Str::uuid(),
                'name_en' => $zone['name_en'],
                'name_ar' => $zone['name_ar'],
                'code' => $zone['code'],
                'seats_total' => $zone['seats_total'],
                'diaspora_allowed' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Electoral Zones seeded successfully!');
    }
}
