<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Tags are used for media_report categorization.
     * Per SQL schema: tag_id (INT AUTO_INCREMENT), tag_name (VARCHAR(50) UNIQUE)
     */
    public function run(): void
    {
        $tags = [
            // Political Issues
            'Economy',
            'Security',
            'Corruption',
            'Healthcare',
            'Education',
            'Environment',
            'Infrastructure',
            'Foreign Policy',
            'National Defense',
            
            // Election Topics
            'Electoral Reform',
            'Voter Rights',
            'Campaign Finance',
            'Electoral Violence',
            'Ballot Security',
            'Polling Procedures',
            
            // Lebanese Sectarian Communities
            'Maronite',
            'Sunni',
            'Shia',
            'Druze',
            'Greek Orthodox',
            'Greek Catholic',
            
            // Political Movements
            'March 8',
            'March 14',
            'Independent',
            'Youth Movement',
            
            // Geographic
            'Beirut',
            'Mount Lebanon',
            'North Lebanon',
            'South Lebanon',
            'Bekaa',
            'Nabatieh',
            
            // Media Types
            'Breaking News',
            'Analysis',
            'Opinion',
            'Investigation',
            'Interview',
            'Fact Check',
        ];

        foreach ($tags as $tagName) {
            DB::table('tags')->insert([
                'tag_name' => $tagName,
            ]);
        }

        $this->command->info(count($tags) . ' tags seeded successfully!');
    }
}
