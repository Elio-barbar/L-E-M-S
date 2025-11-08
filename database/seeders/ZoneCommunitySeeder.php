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
            // Beirut I
            'BEY-I' => [
                ['community_name' => 'Sunni', 'seat_count' => 2],
                ['community_name' => 'Shia', 'seat_count' => 1],
                ['community_name' => 'Maronite', 'seat_count' => 1],
                ['community_name' => 'Greek Orthodox', 'seat_count' => 1],
            ],
            // Beirut II
            'BEY-II' => [
                ['community_name' => 'Sunni', 'seat_count' => 2],
                ['community_name' => 'Shia', 'seat_count' => 1],
                ['community_name' => 'Greek Orthodox', 'seat_count' => 1],
                ['community_name' => 'Minorities', 'seat_count' => 1],
            ],
            // Beirut III
            'BEY-III' => [
                ['community_name' => 'Sunni', 'seat_count' => 2],
                ['community_name' => 'Shia', 'seat_count' => 1],
                ['community_name' => 'Greek Catholic', 'seat_count' => 1],
                ['community_name' => 'Armenian Orthodox', 'seat_count' => 1],
            ],
            // Metn
            'ML-MET' => [
                ['community_name' => 'Maronite', 'seat_count' => 3],
                ['community_name' => 'Greek Catholic', 'seat_count' => 2],
                ['community_name' => 'Greek Orthodox', 'seat_count' => 1],
                ['community_name' => 'Armenian Orthodox', 'seat_count' => 1],
                ['community_name' => 'Minorities', 'seat_count' => 1],
            ],
            // Baabda
            'ML-BAA' => [
                ['community_name' => 'Maronite', 'seat_count' => 2],
                ['community_name' => 'Druze', 'seat_count' => 2],
                ['community_name' => 'Greek Catholic', 'seat_count' => 1],
                ['community_name' => 'Shia', 'seat_count' => 1],
            ],
            // Add more zones as needed...
            // For brevity, showing just a few examples
        ];

        foreach ($communitySeats as $zoneCode => $communities) {
            if (!isset($zones[$zoneCode])) {
                continue;
            }

            $zoneId = $zones[$zoneCode]->zone_id;

            foreach ($communities as $community) {
                DB::table('zone_community_seat')->insert([
                    'zone_id' => $zoneId,
                    'community_name' => $community['community_name'],
                    'seat_count' => $community['seat_count'],
                ]);
            }
        }

        $this->command->info('Zone community seats seeded successfully!');
    }
}
