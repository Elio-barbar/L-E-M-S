<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ZoneDistrictSeeder extends Seeder
{
    /**
     * Seed zone-district relationships
     * Links electoral zones to their constituent districts
     */
    public function run(): void
    {
        // Get zones and districts
        $zones = DB::table('electoral_zone')->select('zone_id', 'code')->get()->keyBy('code');
        $districts = DB::table('district')->select('district_id', 'code')->get()->keyBy('code');

        // Map zones to districts
        $zoneDistrictMappings = [
            // Beirut zones map to Beirut district
            'BEY-I' => ['BEY'],
            'BEY-II' => ['BEY'],
            'BEY-III' => ['BEY'],

            // Mount Lebanon zones
            'ML-MET' => ['METN'],
            'ML-BAA' => ['BAABDA'],
            'ML-ALY' => ['ALEY'],
            'ML-CHO' => ['CHOUF'],
            'ML-KES' => ['KESROUAN', 'JBEIL'],

            // North Lebanon zones
            'NL-TRP' => ['TRIPOLI'],
            'NL-ZGH' => ['ZGHARTA'],
            'NL-KOR' => ['KOURA'],
            'NL-BSH' => ['BSHARRI'],
            'NL-BAT' => ['BATROUN'],
            'NL-MIN' => ['MINIEH', 'DANNIYEH'],

            // South Lebanon zones
            'SL-SID' => ['SIDON'],
            'SL-TYR' => ['TYRE'],
            'SL-JEZ' => ['JEZZINE'],

            // Beqaa zones
            'BQ-ZAH' => ['ZAHLE'],
            'BQ-WES' => ['WEST_BEQAA', 'RACHAYA'],
        ];

        foreach ($zoneDistrictMappings as $zoneCode => $districtCodes) {
            if (!isset($zones[$zoneCode])) {
                continue;
            }

            $zoneId = $zones[$zoneCode]->zone_id;

            foreach ($districtCodes as $districtCode) {
                if (!isset($districts[$districtCode])) {
                    $this->command->warn("District not found: {$districtCode}");
                    continue;
                }

                DB::table('zone_district')->insert([
                    'zone_id' => $zoneId,
                    'district_id' => $districts[$districtCode]->district_id,
                ]);
            }
        }

        $this->command->info('Zone-district relationships seeded successfully!');
    }
}
