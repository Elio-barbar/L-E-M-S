<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add city_id to polling_center for hierarchical vote counting.
     * This enables: Station → Center → City → District → Zone vote aggregation.
     */
    public function up(): void
    {
        Schema::table('polling_center', function (Blueprint $table) {
            $table->string('city_id', 36)->nullable()->after('district_id');
            $table->foreign('city_id')->references('city_id')->on('city')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('polling_center', function (Blueprint $table) {
            $table->dropForeign(['city_id']);
            $table->dropColumn('city_id');
        });
    }
};
