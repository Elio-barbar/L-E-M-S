<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get governorates
        $beirut = DB::table('governorate')->where('code', 'BEY')->first();
        $mountLebanon = DB::table('governorate')->where('code', 'ML')->first();
        $northLebanon = DB::table('governorate')->where('code', 'NL')->first();

        if (!$beirut || !$mountLebanon || !$northLebanon) {
            $this->command->error('Governorates must be seeded first!');
            return;
        }

        $districts = [
            // Beirut Districts
            ['gov_id' => $beirut->gov_id, 'name_en' => 'Achrafieh', 'name_ar' => 'الأشرفية', 'code' => 'ACH'],
            ['gov_id' => $beirut->gov_id, 'name_en' => 'Rmeil', 'name_ar' => 'الرميل', 'code' => 'RML'],
            ['gov_id' => $beirut->gov_id, 'name_en' => 'Saifi', 'name_ar' => 'الصيفي', 'code' => 'SAF'],
            ['gov_id' => $beirut->gov_id, 'name_en' => 'Bachoura', 'name_ar' => 'الباشورة', 'code' => 'BCH'],
            ['gov_id' => $beirut->gov_id, 'name_en' => 'Medawar', 'name_ar' => 'المدور', 'code' => 'MDW'],
            
            // Mount Lebanon Districts
            ['gov_id' => $mountLebanon->gov_id, 'name_en' => 'Jdeideh', 'name_ar' => 'جديدة المتن', 'code' => 'JDD'],
            ['gov_id' => $mountLebanon->gov_id, 'name_en' => 'Baabda', 'name_ar' => 'بعبدا', 'code' => 'BBD'],
            ['gov_id' => $mountLebanon->gov_id, 'name_en' => 'Aley', 'name_ar' => 'عاليه', 'code' => 'ALY'],
            ['gov_id' => $mountLebanon->gov_id, 'name_en' => 'Chouf', 'name_ar' => 'الشوف', 'code' => 'CHF'],
            ['gov_id' => $mountLebanon->gov_id, 'name_en' => 'Keserwan', 'name_ar' => 'كسروان', 'code' => 'KES'],
            
            // North Lebanon Districts
            ['gov_id' => $northLebanon->gov_id, 'name_en' => 'Tripoli', 'name_ar' => 'طرابلس', 'code' => 'TRP'],
            ['gov_id' => $northLebanon->gov_id, 'name_en' => 'Zgharta', 'name_ar' => 'زغرتا', 'code' => 'ZGH'],
            ['gov_id' => $northLebanon->gov_id, 'name_en' => 'Bsharri', 'name_ar' => 'بشري', 'code' => 'BSH'],
        ];

        foreach ($districts as $district) {
            DB::table('district')->insert([
                'district_id' => (string) Str::uuid(),
                'gov_id' => $district['gov_id'],
                'name_en' => $district['name_en'],
                'name_ar' => $district['name_ar'],
                'code' => $district['code'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Districts seeded successfully!');
    }
}
