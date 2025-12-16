<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PollingCenter;
use App\Models\City;

class LinkPollingCentersToCities extends Command
{
    protected $signature = 'app:link-centers-to-cities';
    protected $description = 'Auto-assign polling centers to cities based on district';

    public function handle()
    {
        $centers = PollingCenter::whereNull('city_id')->get();
        $this->info("Found {$centers->count()} unlinked centers");

        $updated = 0;
        foreach ($centers as $center) {
            $cities = City::where('district_id', $center->district_id)->get();
            
            if ($cities->count() == 0) {
                continue;
            }
            
            if ($cities->count() == 1) {
                $center->city_id = $cities->first()->city_id;
                $center->save();
                $updated++;
            } else {
                // Try name matching
                $matched = false;
                foreach ($cities as $city) {
                    if (stripos($center->name, $city->name_en) !== false ||
                        stripos($center->address ?? '', $city->name_en) !== false) {
                        $center->city_id = $city->city_id;
                        $center->save();
                        $updated++;
                        $matched = true;
                        break;
                    }
                }
                // Default to first city
                if (!$matched) {
                    $center->city_id = $cities->first()->city_id;
                    $center->save();
                    $updated++;
                }
            }
        }

        $this->info("Linked $updated centers to cities");
        return 0;
    }
}
