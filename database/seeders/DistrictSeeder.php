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
        $northLebanon = DB::table('governorate')->where('code', 'NOR')->first();
        $akkar = DB::table('governorate')->where('code', 'AKK')->first();
        $beqaa = DB::table('governorate')->where('code', 'BQA')->first();
        $baalbekHermel = DB::table('governorate')->where('code', 'BH')->first();
        $southLebanon = DB::table('governorate')->where('code', 'SOU')->first();
        $nabatieh = DB::table('governorate')->where('code', 'NAB')->first();

        if (!$beirut || !$mountLebanon || !$northLebanon) {
            $this->command->error('Governorates must be seeded first!');
            return;
        }

        $districts = [
            // Beirut - Single district
            ['gov_id' => $beirut->gov_id, 'name_en' => 'Beirut', 'name_ar' => 'بيروت', 'code' => 'BEY-1'],
            
            // Mount Lebanon
            ['gov_id' => $mountLebanon->gov_id, 'name_en' => 'Jbeil', 'name_ar' => 'جبيل', 'code' => 'ML-JBE'],
            ['gov_id' => $mountLebanon->gov_id, 'name_en' => 'Keserwan', 'name_ar' => 'كسروان', 'code' => 'ML-KES'],
            ['gov_id' => $mountLebanon->gov_id, 'name_en' => 'Matn', 'name_ar' => 'المتن', 'code' => 'ML-MAT'],
            ['gov_id' => $mountLebanon->gov_id, 'name_en' => 'Baabda', 'name_ar' => 'بعبدا', 'code' => 'ML-BAA'],
            ['gov_id' => $mountLebanon->gov_id, 'name_en' => 'Aley', 'name_ar' => 'عاليه', 'code' => 'ML-ALE'],
            ['gov_id' => $mountLebanon->gov_id, 'name_en' => 'Chouf', 'name_ar' => 'الشوف', 'code' => 'ML-CHO'],
            
            // North Lebanon
            ['gov_id' => $northLebanon->gov_id, 'name_en' => 'Tripoli', 'name_ar' => 'طرابلس', 'code' => 'NOR-TRI'],
            ['gov_id' => $northLebanon->gov_id, 'name_en' => 'Minieh-Danniyeh', 'name_ar' => 'المنية - الضنية', 'code' => 'NOR-MIN'],
            ['gov_id' => $northLebanon->gov_id, 'name_en' => 'Zgharta', 'name_ar' => 'زغرتا', 'code' => 'NOR-ZGA'],
            ['gov_id' => $northLebanon->gov_id, 'name_en' => 'Koura', 'name_ar' => 'الكورة', 'code' => 'NOR-KOU'],
            ['gov_id' => $northLebanon->gov_id, 'name_en' => 'Batroun', 'name_ar' => 'البترون', 'code' => 'NOR-BAT'],
            ['gov_id' => $northLebanon->gov_id, 'name_en' => 'Bcharre', 'name_ar' => 'بشري', 'code' => 'NOR-BCH'],
            
            // Akkar
            ['gov_id' => $akkar->gov_id, 'name_en' => 'Akkar', 'name_ar' => 'عكار', 'code' => 'AKK-1'],
            
            // Bekaa
            ['gov_id' => $beqaa->gov_id, 'name_en' => 'Zahle', 'name_ar' => 'زحلة', 'code' => 'BQA-ZAH'],
            ['gov_id' => $beqaa->gov_id, 'name_en' => 'West Bekaa', 'name_ar' => 'البقاع الغربي', 'code' => 'BQA-WBE'],
            ['gov_id' => $beqaa->gov_id, 'name_en' => 'Rachaya', 'name_ar' => 'راشيا', 'code' => 'BQA-RAS'],
            
            // Baalbek-Hermel
            ['gov_id' => $baalbekHermel->gov_id, 'name_en' => 'Baalbek', 'name_ar' => 'بعلبك', 'code' => 'BH-BAA'],
            ['gov_id' => $baalbekHermel->gov_id, 'name_en' => 'Hermel', 'name_ar' => 'الهرمل', 'code' => 'BH-HER'],
            
            // South Lebanon
            ['gov_id' => $southLebanon->gov_id, 'name_en' => 'Saida (Sidon)', 'name_ar' => 'صيدا', 'code' => 'SOU-SAI'],
            ['gov_id' => $southLebanon->gov_id, 'name_en' => 'Jezzine', 'name_ar' => 'جزين', 'code' => 'SOU-JEZ'],
            ['gov_id' => $southLebanon->gov_id, 'name_en' => 'Tyre (Sour)', 'name_ar' => 'صور', 'code' => 'SOU-TYR'],
            
            // Nabatieh
            ['gov_id' => $nabatieh->gov_id, 'name_en' => 'Bint Jbeil', 'name_ar' => 'بنت جبيل', 'code' => 'NAB-BIN'],
            ['gov_id' => $nabatieh->gov_id, 'name_en' => 'Marjayoun', 'name_ar' => 'مرجعيون', 'code' => 'NAB-MAR'],
            ['gov_id' => $nabatieh->gov_id, 'name_en' => 'Hasbaya', 'name_ar' => 'حاصبيا', 'code' => 'NAB-HAS'],
            ['gov_id' => $nabatieh->gov_id, 'name_en' => 'Nabatieh', 'name_ar' => 'النبطية', 'code' => 'NAB-NAB'],
        ];

        foreach ($districts as $district) {
            $exists = DB::table('district')->where('code', $district['code'])->exists();

            if (!$exists) {
                DB::table('district')->insert([
                    'district_id' => (string) Str::uuid(),
                    'gov_id' => $district['gov_id'],
                    'name_en' => $district['name_en'],
                    'name_ar' => $district['name_ar'],
                    'code' => $district['code'],
                ]);
            }
        }

        $this->command->info('Districts seeded successfully!');
    }
}
