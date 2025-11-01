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
            ['name_en' => 'North Lebanon', 'name_ar' => 'الشمال', 'code' => 'NL'],
            ['name_en' => 'South Lebanon', 'name_ar' => 'الجنوب', 'code' => 'SL'],
            ['name_en' => 'Beqaa', 'name_ar' => 'البقاع', 'code' => 'BQ'],
            ['name_en' => 'Nabatieh', 'name_ar' => 'النبطية', 'code' => 'NB'],
            ['name_en' => 'Akkar', 'name_ar' => 'عكار', 'code' => 'AK'],
            ['name_en' => 'Baalbek-Hermel', 'name_ar' => 'بعلبك-الهرمل', 'code' => 'BH'],
        ];

        foreach ($governorates as $gov) {
            DB::table('governorate')->insert([
                'gov_id' => (string) Str::uuid(),
                'name_en' => $gov['name_en'],
                'name_ar' => $gov['name_ar'],
                'code' => $gov['code'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Governorates seeded successfully!');
    }
}
