<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DelegateAccreditationSeeder extends Seeder
{
    public function run(): void
    {
        $election = DB::table('election')->where('code', 'PARL-2022')->first();
        $lists = DB::table('list')->where('approved', true)->get();

        if (!$election || $lists->count() === 0) {
            $this->command->error('Election and approved Lists must be seeded first!');
            return;
        }

        // Create 2-4 delegate accreditations per list
        foreach ($lists as $list) {
            $numDelegates = rand(2, 4);
            
            for ($i = 0; $i < $numDelegates; $i++) {
                $badgeNo = 'DEL-' . $list->list_no . '-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT);
                
                DB::table('delegate_accreditation')->insert([
                    'acc_id' => (string) Str::uuid(),
                    'election_id' => $election->election_id,
                    'list_id' => $list->list_id,
                    'issuing_auth' => 'Electoral Supervisory Commission',
                    'badge_no' => $badgeNo,
                    'valid_from' => '2022-05-01 00:00:00',
                    'valid_to' => '2022-05-31 23:59:59',
                    'created_at' => now()->subDays(rand(30, 60)),
                    'updated_at' => now()->subDays(rand(0, 30)),
                ]);
            }
        }

        $this->command->info('Delegate accreditations seeded successfully!');
    }
}
