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
        $southLebanon = DB::table('governorate')->where('code', 'SL')->first();
        $beqaa = DB::table('governorate')->where('code', 'BQ')->first();
        $nabatieh = DB::table('governorate')->where('code', 'NB')->first();
        $akkar = DB::table('governorate')->where('code', 'AK')->first();
        $baalbek = DB::table('governorate')->where('code', 'BH')->first();

        if (!$beirut || !$mountLebanon || !$northLebanon) {
            $this->command->error('Governorates must be seeded first!');
            return;
        }

        $districts = [
            // Beirut Governorate - Single district
            ['gov_id' => $beirut->gov_id, 'name_en' => 'Beirut', 'name_ar' => 'بيروت', 'code' => 'BEY'],
            
            // Mount Lebanon Governorate Districts
            ['gov_id' => $mountLebanon->gov_id, 'name_en' => 'Metn', 'name_ar' => 'المتن', 'code' => 'METN'],
            ['gov_id' => $mountLebanon->gov_id, 'name_en' => 'Baabda', 'name_ar' => 'بعبدا', 'code' => 'BAABDA'],
            ['gov_id' => $mountLebanon->gov_id, 'name_en' => 'Aley', 'name_ar' => 'عاليه', 'code' => 'ALEY'],
            ['gov_id' => $mountLebanon->gov_id, 'name_en' => 'Chouf', 'name_ar' => 'الشوف', 'code' => 'CHOUF'],
            ['gov_id' => $mountLebanon->gov_id, 'name_en' => 'Keserwan', 'name_ar' => 'كسروان', 'code' => 'KESROUAN'],
            ['gov_id' => $mountLebanon->gov_id, 'name_en' => 'Jbeil', 'name_ar' => 'جبيل', 'code' => 'JBEIL'],
            
            // North Lebanon Governorate Districts
            ['gov_id' => $northLebanon->gov_id, 'name_en' => 'Tripoli', 'name_ar' => 'طرابلس', 'code' => 'TRIPOLI'],
            ['gov_id' => $northLebanon->gov_id, 'name_en' => 'Zgharta', 'name_ar' => 'زغرتا', 'code' => 'ZGHARTA'],
            ['gov_id' => $northLebanon->gov_id, 'name_en' => 'Koura', 'name_ar' => 'الكورة', 'code' => 'KOURA'],
            ['gov_id' => $northLebanon->gov_id, 'name_en' => 'Bsharri', 'name_ar' => 'بشري', 'code' => 'BSHARRI'],
            ['gov_id' => $northLebanon->gov_id, 'name_en' => 'Batroun', 'name_ar' => 'البترون', 'code' => 'BATROUN'],
            ['gov_id' => $northLebanon->gov_id, 'name_en' => 'Minieh', 'name_ar' => 'المنية', 'code' => 'MINIEH'],
            ['gov_id' => $northLebanon->gov_id, 'name_en' => 'Danniyeh', 'name_ar' => 'الضنية', 'code' => 'DANNIYEH'],
        ];

        // Add South Lebanon districts if governorate exists
        if ($southLebanon) {
            $districts = array_merge($districts, [
                ['gov_id' => $southLebanon->gov_id, 'name_en' => 'Sidon', 'name_ar' => 'صيدا', 'code' => 'SIDON'],
                ['gov_id' => $southLebanon->gov_id, 'name_en' => 'Tyre', 'name_ar' => 'صور', 'code' => 'TYRE'],
                ['gov_id' => $southLebanon->gov_id, 'name_en' => 'Jezzine', 'name_ar' => 'جزين', 'code' => 'JEZZINE'],
            ]);
        }

        // Add Beqaa districts if governorate exists
        if ($beqaa) {
            $districts = array_merge($districts, [
                ['gov_id' => $beqaa->gov_id, 'name_en' => 'Zahle', 'name_ar' => 'زحلة', 'code' => 'ZAHLE'],
                ['gov_id' => $beqaa->gov_id, 'name_en' => 'West Beqaa', 'name_ar' => 'البقاع الغربي', 'code' => 'WEST_BEQAA'],
                ['gov_id' => $beqaa->gov_id, 'name_en' => 'Rachaya', 'name_ar' => 'راشيا', 'code' => 'RACHAYA'],
            ]);
        }

        foreach ($districts as $district) {
            DB::table('district')->insert([
                'district_id' => (string) Str::uuid(),
                'gov_id' => $district['gov_id'],
                'name_en' => $district['name_en'],
                'name_ar' => $district['name_ar'],
                'code' => $district['code'],
            ]);
        }

        $this->command->info('Districts seeded successfully!');
    }
}
