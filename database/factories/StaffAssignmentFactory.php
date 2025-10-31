<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Staff;
use App\Models\PollingStation;

class StaffAssignmentFactory extends Factory
{
    public function definition()
    {
        $staff = Staff::factory()->create();
        $station = PollingStation::factory()->create();
        $electionId = \App\Models\Election::factory()->create()->election_id;

        return [
            'staff_asg_id' => (string) Str::uuid(),
            'election_id' => $electionId,
            'station_id' => $station->station_id,
            'staff_id' => $staff->staff_id,
            'duty' => $this->faker->randomElement(['Opening','Voting','Counting','IT','Security']),
            'shift_start_ts' => now(),
            'shift_end_ts' => null,
        ];
    }
}
