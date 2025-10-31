<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ListEntity;

class ListSeeder extends Seeder
{
    public function run(): void
    {
        ListEntity::factory()->count(6)->create();
    }
}
