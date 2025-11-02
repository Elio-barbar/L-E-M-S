<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ElectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $elections = [
            [
                'election_id' => (string) Str::uuid(),
                'code' => 'PARL-2022',
                'name' => 'Lebanese Parliamentary Elections 2022',
                'type' => 'Parliamentary',
                'decree_no' => '2022/01',
                'announcement_date' => '2022-01-15',
                'election_date' => '2022-05-15',
                'start_time' => '07:00:00',
                'end_time' => '19:00:00',
                'status' => 'Certified',
                'law_version' => 'Law 44/2017',
                'notes' => 'Parliamentary elections held under proportional representation system',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'election_id' => (string) Str::uuid(),
                'code' => 'PARL-2026',
                'name' => 'Lebanese Parliamentary Elections 2026',
                'type' => 'Parliamentary',
                'decree_no' => null,
                'announcement_date' => null,
                'election_date' => '2026-05-15',
                'start_time' => '07:00:00',
                'end_time' => '19:00:00',
                'status' => 'Planned',
                'law_version' => 'Law 44/2017',
                'notes' => 'Upcoming parliamentary elections',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($elections as $election) {
            DB::table('election')->insert($election);
        }

        $this->command->info('Elections seeded successfully!');
    }
}
