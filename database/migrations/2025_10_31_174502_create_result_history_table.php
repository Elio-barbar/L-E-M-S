<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * DISABLED: Future enhancement for result tracking.
     * Not needed now, can be added later if required.
     */
    public function up(): void
    {
        // DISABLED - result_history table not in current schema
        return;
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // DISABLED
        return;
    }
};
