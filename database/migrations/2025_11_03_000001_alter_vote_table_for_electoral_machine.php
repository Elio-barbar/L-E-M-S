<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Disabled - vote table already has voter_id from main migration
    }

    public function down(): void
    {
        // Disabled
    }
};