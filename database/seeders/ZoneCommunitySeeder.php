<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ZoneCommunitySeeder extends Seeder
{
    /**
     * Seed community seat allocations for each electoral zone
     * Based on Lebanese confessional system
     */
    public function run(): void
    {
        // Get zone IDs by code
        $zones = DB::table('electoral_zone')->select('zone_id', 'code')->get()->keyBy('code');

        $communitySeats = [
            // Beirut I (8 seats)
            'BEY1' => [
                ['community_name' => 'Maronite', 'seat_count' => 1],
                ['community_name' => 'Greek Orthodox', 'seat_count' => 1],
                ['community_name' => 'Greek Catholic', 'seat_count' => 1],
                ['community_name' => 'Armenian Orthodox', 'seat_count' => 3],
                ['community_name' => 'Armenian Catholic', 'seat_count' => 1],
                ['community_name' => 'Minorities', 'seat_count' => 1],
            ],
            
            // Beirut II (11 seats)
            'BEY2' => [
                ['community_name' => 'Sunni', 'seat_count' => 6],
                ['community_name' => 'Shia', 'seat_count' => 2],
                ['community_name' => 'Greek Orthodox', 'seat_count' => 1],
                ['community_name' => 'Evangelical', 'seat_count' => 1],
                ['community_name' => 'Other Christian', 'seat_count' => 1],
            ],

            // Mount Lebanon I (8 seats)
            'ML1' => [
                ['community_name' => 'Maronite', 'seat_count' => 7],
                ['community_name' => 'Shia', 'seat_count' => 1],
            ],

            // Mount Lebanon II (8 seats)
            'ML2' => [
                ['community_name' => 'Maronite', 'seat_count' => 4],
                ['community_name' => 'Greek Orthodox', 'seat_count' => 2],
                ['community_name' => 'Greek Catholic', 'seat_count' => 1],
                ['community_name' => 'Armenian Orthodox', 'seat_count' => 1],
            ],

            // Mount Lebanon III (6 seats)
            'ML3' => [
                ['community_name' => 'Maronite', 'seat_count' => 3],
                ['community_name' => 'Shia', 'seat_count' => 2],
                ['community_name' => 'Druze', 'seat_count' => 1],
            ],

            // Mount Lebanon IV (13 seats)
            'ML4' => [
                ['community_name' => 'Maronite', 'seat_count' => 5],
                ['community_name' => 'Druze', 'seat_count' => 4],
                ['community_name' => 'Sunni', 'seat_count' => 2],
                ['community_name' => 'Greek Catholic', 'seat_count' => 1],
                ['community_name' => 'Greek Orthodox', 'seat_count' => 1],
            ],

            // North I / Akkar (7 seats)
            'AKK1' => [
                ['community_name' => 'Sunni', 'seat_count' => 3],
                ['community_name' => 'Greek Orthodox', 'seat_count' => 2],
                ['community_name' => 'Maronite', 'seat_count' => 1],
                ['community_name' => 'Alawite', 'seat_count' => 1],
            ],

            // North II (11 seats)
            'NOR2' => [
                ['community_name' => 'Sunni', 'seat_count' => 8],
                ['community_name' => 'Alawite', 'seat_count' => 2],
                ['community_name' => 'Maronite', 'seat_count' => 1],
            ],

            // North III (10 seats)
            'NOR3' => [
                ['community_name' => 'Maronite', 'seat_count' => 7],
                ['community_name' => 'Greek Orthodox', 'seat_count' => 3],
            ],

            // Bekaa I (7 seats)
            'BQA1' => [
                ['community_name' => 'Sunni', 'seat_count' => 2],
                ['community_name' => 'Shia', 'seat_count' => 1],
                ['community_name' => 'Maronite', 'seat_count' => 1],
                ['community_name' => 'Greek Catholic', 'seat_count' => 2],
                ['community_name' => 'Greek Orthodox', 'seat_count' => 1],
            ],

            // Bekaa II (6 seats)
            'BQA2' => [
                ['community_name' => 'Sunni', 'seat_count' => 2],
                ['community_name' => 'Shia', 'seat_count' => 1],
                ['community_name' => 'Maronite', 'seat_count' => 1],
                ['community_name' => 'Greek Orthodox', 'seat_count' => 1],
                ['community_name' => 'Druze', 'seat_count' => 1],
            ],

            // Bekaa III (10 seats)
            'BQA3' => [
                ['community_name' => 'Shia', 'seat_count' => 6],
                ['community_name' => 'Sunni', 'seat_count' => 2],
                ['community_name' => 'Maronite', 'seat_count' => 1],
                ['community_name' => 'Greek Catholic', 'seat_count' => 1],
            ],

            // South I (5 seats)
            'SOU1' => [
                ['community_name' => 'Sunni', 'seat_count' => 2],
                ['community_name' => 'Maronite', 'seat_count' => 2],
                ['community_name' => 'Greek Catholic', 'seat_count' => 1],
            ],

            // South II (7 seats)
            'SOU2' => [
                ['community_name' => 'Shia', 'seat_count' => 6],
                ['community_name' => 'Greek Catholic', 'seat_count' => 1],
            ],

            // South III (11 seats)
            'SOU3' => [
                ['community_name' => 'Shia', 'seat_count' => 10],
                ['community_name' => 'Greek Catholic', 'seat_count' => 1],
            ],
        ];

        foreach ($communitySeats as $zoneCode => $communities) {
            if (!isset($zones[$zoneCode])) {
                $this->command->warn("Zone not found: {$zoneCode}");
                continue;
            }

            $zoneId = $zones[$zoneCode]->zone_id;

            foreach ($communities as $community) {
                // Check if exists
                $exists = DB::table('zone_community_seat')
                    ->where('zone_id', $zoneId)
                    ->where('community_name', $community['community_name'])
                    ->exists();

                if (!$exists) {
                    DB::table('zone_community_seat')->insert([
                        'zone_id' => $zoneId,
                        'community_name' => $community['community_name'],
                        'seat_count' => $community['seat_count'],
                    ]);
                }
            }
        }

        $this->command->info('Zone community seats seeded successfully! Total: 128 seats across 15 constituencies');
    }
}
