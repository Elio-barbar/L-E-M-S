<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DonorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get election and parties
        $election = DB::table('election')->where('code', 'PARL-2022')->first();
        $parties = DB::table('party')->get();

        if (!$election || $parties->count() === 0) {
            $this->command->error('Election and Parties must be seeded first!');
            return;
        }

        $donorNames = [
            'Lebanese Business Council', 'Ahmad Khalil', 'Maria Geagea', 'Hassan Nasrallah Foundation',
            'Future Movement Supporters', 'Free Patriotic Movement Friends', 'Progressive Socialist Party Backers',
            'Lebanese Forces Association', 'Amal Movement Donors', 'Kataeb Party Supporters',
            'Marada Movement Patrons', 'Tripoli Business Association', 'Sidon Merchants Union',
            'Zahle Agricultural Cooperative', 'Tyre Fishermen Association'
        ];

        foreach ($donorNames as $idx => $name) {
            $type = $idx % 3 === 0 ? 'Org' : 'Person';
            $donorId = (string) Str::uuid();

            DB::table('donor')->insert([
                'donor_id' => $donorId,
                'type' => $type,
                'name' => $name,
                'nat_id_or_regno' => $type === 'Person' ? sprintf('%d', rand(10000000, 99999999)) : 'REG-' . rand(100000, 999999),
                'country' => 'Lebanon',
                'phone' => '+961' . rand(70000000, 79999999),
                'email' => strtolower(str_replace(' ', '.', substr($name, 0, 20))) . '@example.com',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Create 1-3 donations for each donor
            $donationCount = rand(1, 3);
            for ($i = 0; $i < $donationCount; $i++) {
                $party = $parties[array_rand($parties->toArray())];
                $amount = rand(1000, 100000);
                
                DB::table('donation')->insert([
                    'donation_id' => (string) Str::uuid(),
                    'election_id' => $election->election_id,
                    'donor_id' => $donorId,
                    'candidate_id' => null,
                    'list_id' => null,
                    'party_id' => $party->party_id,
                    'amount' => $amount,
                    'currency' => 'LBP',
                    'method' => ['Cash', 'Bank', 'Online', 'InKind'][array_rand(['Cash', 'Bank', 'Online', 'InKind'])],
                    'date_received' => now()->subDays(rand(1, 365)),
                    'is_anonymous' => rand(1, 10) === 1,
                    'compliance_status' => rand(1, 10) > 2 ? 'Compliant' : (rand(1, 2) === 1 ? 'Pending' : 'Breach'),
                    'notes' => rand(0, 1) ? 'Donation received with thanks' : null,
                    'created_at' => now()->subDays(rand(1, 365)),
                    'updated_at' => now()->subDays(rand(0, 180)),
                ]);
            }
        }

        $this->command->info('Donors and Donations seeded successfully!');
    }
}
