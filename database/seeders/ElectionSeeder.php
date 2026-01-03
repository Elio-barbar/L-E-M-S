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
                'code' => 'PE-2022',
                'name' => '2022 Parliamentary Election',
                'type' => 'Parliamentary',
                'decree_no' => '2022/01',
                'announcement_date' => '2022-01-15',
                'election_date' => '2022-05-15',
                'start_time' => '07:00:00',
                'end_time' => '19:00:00',
                'status' => 'Certified',
                'law_version' => '44/2017',
                'notes' => 'Parliamentary elections held under proportional representation system (Law 44/2017)',
            ],
            [
                'election_id' => (string) Str::uuid(),
                'code' => 'PE-2026',
                'name' => '2026 Parliamentary Election',
                'type' => 'Parliamentary',
                'decree_no' => null,
                'announcement_date' => null,
                'election_date' => '2026-05-15',
                'start_time' => '07:00:00',
                'end_time' => '19:00:00',
                'status' => 'Planned',
                'law_version' => '44/2017',
                'notes' => 'Upcoming parliamentary elections',
            ],
        ];

        foreach ($elections as $election) {
            $exists = DB::table('election')->where('code', $election['code'])->exists();
            
            if (!$exists) {
                DB::table('election')->insert($election);
            }
        }

        $this->command->info('Elections seeded successfully!');
    }
}
