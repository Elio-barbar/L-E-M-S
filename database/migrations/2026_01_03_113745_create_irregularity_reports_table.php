<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('irregularity_reports', function (Blueprint $table) {
            $table->string('report_id', 36)->primary();
            $table->string('user_id', 36);
            $table->string('station_id', 36);
            $table->string('election_id', 36);
            $table->string('type', 50); // fraud, procedural, violence, other
            $table->text('description');
            $table->string('status', 20)->default('pending'); // pending, investigating, resolved, dismissed
            $table->string('media_url', 255)->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('user_id')->on('user')->onDelete('cascade');
            $table->foreign('station_id')->references('station_id')->on('polling_station')->onDelete('cascade');
            $table->foreign('election_id')->references('election_id')->on('election')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('irregularity_reports');
    }
};
