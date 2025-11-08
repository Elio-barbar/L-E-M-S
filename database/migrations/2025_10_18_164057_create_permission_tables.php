<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * DISABLED: Permission system is skipped for now.
     * The role_assignment is sufficient. Can be added later if required.
     */
    public function up(): void
    {
        // DISABLED - permission/role_permission tables not in current schema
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
