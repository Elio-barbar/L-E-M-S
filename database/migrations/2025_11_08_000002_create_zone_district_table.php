<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Junction table for many-to-many relationship between zones and districts.
     */
    public function up(): void
    {
        Schema::create('zone_district', function (Blueprint $table) {
            $table->char('zone_id', 36);
            $table->char('district_id', 36);
            
            $table->primary(['zone_id', 'district_id']);
            $table->foreign('zone_id')
                  ->references('zone_id')
                  ->on('electoral_zone')
                  ->onDelete('cascade');
            $table->foreign('district_id')
                  ->references('district_id')
                  ->on('district')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zone_district');
    }
};
