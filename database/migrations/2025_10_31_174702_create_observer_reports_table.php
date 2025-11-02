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
        Schema::create('observer_report', function (Blueprint $table) {
            $table->string('obs_report_id', 36)->primary();
            $table->string('mission_id', 36);
            $table->string('election_id', 36);
            $table->enum('scope', ['Station', 'District', 'Zone', 'National']);
            $table->timestamp('submitted_ts')->nullable();
            $table->json('findings_json')->nullable();
            $table->json('scorecards_json')->nullable();
            $table->string('url', 250)->nullable();
            $table->foreign('mission_id')->references('mission_id')->on('observer_mission')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('election_id')->references('election_id')->on('election')->onDelete('restrict')->onUpdate('cascade');
            $table->timestamps(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('observer_report');
    }
};
