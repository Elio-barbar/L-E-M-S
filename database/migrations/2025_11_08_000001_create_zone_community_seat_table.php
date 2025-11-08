<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Normalizes the seats_by_community_json field from electoral_zone table.
     */
    public function up(): void
    {
        Schema::create('zone_community_seat', function (Blueprint $table) {
            $table->char('zone_id', 36);
            $table->string('community_name', 100); // e.g., 'Maronite', 'Sunni', 'Shia', etc.
            $table->integer('seat_count');
            
            $table->primary(['zone_id', 'community_name']);
            $table->foreign('zone_id')
                  ->references('zone_id')
                  ->on('electoral_zone')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zone_community_seat');
    }
};
