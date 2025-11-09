<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MediaTagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Creates relationships between media reports and tags
     */
    public function run(): void
    {
        // Get all media reports and tags
        $mediaReports = DB::table('media_report')->get();
        $tags = DB::table('tags')->get();
        
        if ($mediaReports->isEmpty() || $tags->isEmpty()) {
            $this->command->warn('No media reports or tags found. Please seed them first.');
            return;
        }

        $mediaTagRelations = [];
        
        // Assign relevant tags to each media report based on content
        foreach ($mediaReports as $media) {
            // Each media report gets 1-4 random tags
            $numTags = rand(1, 4);
            $selectedTags = $tags->random(min($numTags, $tags->count()));
            
            foreach ($selectedTags as $tag) {
                $mediaTagRelations[] = [
                    'media_id' => $media->media_id,
                    'tag_id' => $tag->tag_id,
                ];
            }
        }

        // Remove duplicates
        $mediaTagRelations = collect($mediaTagRelations)
            ->unique(function ($item) {
                return $item['media_id'] . '-' . $item['tag_id'];
            })
            ->values()
            ->toArray();

        DB::table('media_tag')->insert($mediaTagRelations);
        
        $this->command->info('Created ' . count($mediaTagRelations) . ' media-tag relationships for ' . $mediaReports->count() . ' media reports.');
    }
}
