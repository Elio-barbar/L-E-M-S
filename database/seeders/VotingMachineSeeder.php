<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VotingMachineSeeder extends Seeder
{
    public function run(): void
    {
        // Get polling stations
        $stations = DB::table('polling_station')->get();
        
        if ($stations->count() === 0) {
            $this->command->error('Polling stations must be seeded first!');
            return;
        }

        $vendors = ['Smartmatic', 'ES&S', 'Dominion Voting', 'Hart InterCivic', 'Lebanese Tech Solutions'];
        $models = ['Model A500', 'Model B750', 'Model C1000', 'VoteSecure Pro', 'ElectSafe 2022'];
        $firmwareVersions = ['v2.5.1', 'v2.6.0', 'v3.0.2', 'v3.1.5', 'v4.0.0'];
        $statuses = ['Ready', 'InUse', 'Fault', 'Decommissioned'];

        $machines = [];

        // Create 2-3 machines per polling station
        foreach ($stations as $station) {
            $machinesPerStation = rand(2, 3);
            
            for ($i = 1; $i <= $machinesPerStation; $i++) {
                $vendor = $vendors[array_rand($vendors)];
                $model = $models[array_rand($models)];
                $status = $statuses[array_rand($statuses)];
                
                // 85% Ready, 10% InUse, 5% Fault
                $rand = rand(1, 100);
                if ($rand <= 85) {
                    $status = 'Ready';
                } elseif ($rand <= 95) {
                    $status = 'InUse';
                } else {
                    $status = 'Fault';
                }

                $serialNo = strtoupper(substr($vendor, 0, 3)) . '-' . date('Y') . '-' . str_pad(count($machines) + 1, 5, '0', STR_PAD_LEFT);
                $sealNo = 'SEAL-' . date('Y') . '-' . str_pad(count($machines) + 1, 4, '0', STR_PAD_LEFT);

                $machines[] = [
                    'machine_id' => (string) Str::uuid(),
                    'vendor' => $vendor,
                    'model' => $model,
                    'serial_no' => $serialNo,
                    'type' => rand(1, 10) > 3 ? 'Electronic' : 'PaperAssist', // 70% Electronic, 30% PaperAssist
                    'firmware_ver' => $firmwareVersions[array_rand($firmwareVersions)],
                    'status' => $status,
                    'seal_no' => $sealNo,
                ];
            }
        }

        // Insert all machines
        foreach ($machines as $machine) {
            DB::table('voting_machine')->insert($machine);
        }

        $this->command->info('Voting machines seeded successfully! Total: ' . count($machines));
    }
}
