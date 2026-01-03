<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GovernorateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $governorates = [
            ['name_en' => 'Beirut', 'name_ar' => 'بيروت', 'code' => 'BEY'],
            ['name_en' => 'Mount Lebanon', 'name_ar' => 'جبل لبنان', 'code' => 'ML'],
            ['name_en' => 'North Lebanon', 'name_ar' => 'الشمال', 'code' => 'NOR'],
            ['name_en' => 'Akkar', 'name_ar' => 'عكار', 'code' => 'AKK'],
            ['name_en' => 'Bekaa', 'name_ar' => 'البقاع', 'code' => 'BQA'],
            ['name_en' => 'Baalbek-Hermel', 'name_ar' => 'بعلبك - الهرمل', 'code' => 'BH'],
            ['name_en' => 'South Lebanon', 'name_ar' => 'الجنوب', 'code' => 'SOU'],
            ['name_en' => 'Nabatieh', 'name_ar' => 'النبطية', 'code' => 'NAB'],
        ];

        foreach ($governorates as $gov) {
            // Check if already exists
            $exists = DB::table('governorate')->where('code', $gov['code'])->exists();
            
            if (!$exists) {
                DB::table('governorate')->insert([
                    'gov_id' => (string) Str::uuid(),
                    'name_en' => $gov['name_en'],
                    'name_ar' => $gov['name_ar'],
                    'code' => $gov['code'],
                ]);
            }
        }

        $this->command->info('Governorates seeded successfully!');
    }
}
