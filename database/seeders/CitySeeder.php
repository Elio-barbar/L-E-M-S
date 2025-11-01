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

        // Lebanese cities organized by district using actual district codes
        $cities = [
            // Beirut districts
            ['name_ar' => 'الأشرفية', 'name_en' => 'Ashrafieh', 'district_code' => 'ACH', 'is_capital' => true],
            ['name_ar' => 'سن الفيل', 'name_en' => 'Sin el Fil', 'district_code' => 'ACH', 'is_capital' => false],
            
            ['name_ar' => 'الحمرا', 'name_en' => 'Hamra', 'district_code' => 'RML', 'is_capital' => false],
            ['name_ar' => 'فردان', 'name_en' => 'Verdun', 'district_code' => 'RML', 'is_capital' => false],
            
            ['name_ar' => 'وسط بيروت', 'name_en' => 'Downtown Beirut', 'district_code' => 'SAF', 'is_capital' => true],
            ['name_ar' => 'الصيفي', 'name_en' => 'Saifi', 'district_code' => 'SAF', 'is_capital' => false],
            
            ['name_ar' => 'الباشورة', 'name_en' => 'Bachoura', 'district_code' => 'BCH', 'is_capital' => true],
            ['name_ar' => 'مصيطبة', 'name_en' => 'Musaitbeh', 'district_code' => 'BCH', 'is_capital' => false],
            
            ['name_ar' => 'الكرنتينا', 'name_en' => 'Karantina', 'district_code' => 'MDW', 'is_capital' => false],
            ['name_ar' => 'المدور', 'name_en' => 'Medawar', 'district_code' => 'MDW', 'is_capital' => true],
            
            // Mount Lebanon districts
            ['name_ar' => 'جديدة المتن', 'name_en' => 'Jdeideh', 'district_code' => 'JDD', 'is_capital' => true],
            ['name_ar' => 'سد البوشرية', 'name_en' => 'Sad el Baouchrieh', 'district_code' => 'JDD', 'is_capital' => false],
            
            ['name_ar' => 'بعبدا', 'name_en' => 'Baabda', 'district_code' => 'BBD', 'is_capital' => true],
            ['name_ar' => 'الحدث', 'name_en' => 'Hadath', 'district_code' => 'BBD', 'is_capital' => false],
            ['name_ar' => 'الشويفات', 'name_en' => 'Choueifat', 'district_code' => 'BBD', 'is_capital' => false],
            
            ['name_ar' => 'عاليه', 'name_en' => 'Aley', 'district_code' => 'ALY', 'is_capital' => true],
            ['name_ar' => 'بحمدون', 'name_en' => 'Bhamdoun', 'district_code' => 'ALY', 'is_capital' => false],
            
            ['name_ar' => 'بعقلين', 'name_en' => 'Baakline', 'district_code' => 'CHF', 'is_capital' => true],
            ['name_ar' => 'دير القمر', 'name_en' => 'Deir el Qamar', 'district_code' => 'CHF', 'is_capital' => false],
            
            ['name_ar' => 'جونية', 'name_en' => 'Jounieh', 'district_code' => 'KES', 'is_capital' => true],
            ['name_ar' => 'جبيل', 'name_en' => 'Byblos', 'district_code' => 'KES', 'is_capital' => false],
            
            // North Lebanon districts
            ['name_ar' => 'طرابلس', 'name_en' => 'Tripoli', 'district_code' => 'TRP', 'is_capital' => true],
            ['name_ar' => 'الميناء', 'name_en' => 'El Mina', 'district_code' => 'TRP', 'is_capital' => false],
            ['name_ar' => 'البداوي', 'name_en' => 'Beddawi', 'district_code' => 'TRP', 'is_capital' => false],
            
            ['name_ar' => 'زغرتا', 'name_en' => 'Zgharta', 'district_code' => 'ZGH', 'is_capital' => true],
            ['name_ar' => 'إهدن', 'name_en' => 'Ehden', 'district_code' => 'ZGH', 'is_capital' => false],
            
            ['name_ar' => 'بشري', 'name_en' => 'Bsharri', 'district_code' => 'BSH', 'is_capital' => true],
            ['name_ar' => 'القديسين', 'name_en' => 'Hasroun', 'district_code' => 'BSH', 'is_capital' => false],
        ];

        // Create a map of district codes to district IDs
        $districtMap = [];
        foreach ($districts as $district) {
            $districtMap[$district->code] = $district->district_id;
        }

        foreach ($cities as $cityData) {
            if (!isset($districtMap[$cityData['district_code']])) {
                continue; // Skip if district doesn't exist
            }

            DB::table('city')->insert([
                'city_id' => (string) Str::uuid(),
                'district_id' => $districtMap[$cityData['district_code']],
                'name_ar' => $cityData['name_ar'],
                'name_en' => $cityData['name_en'],
                'is_capital' => $cityData['is_capital'],
            ]);
        }

        $this->command->info('Cities seeded successfully!');
    }
}
