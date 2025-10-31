<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('campaign_material')) {
            return;
        }

        Schema::create('campaign_material', function (Blueprint $table) {
            $table->string('material_id', 36)->primary();
            $table->string('election_id', 36);
            $table->enum('subject_type', ['Candidate','List','Party']);
            $table->string('subject_id', 36);
            $table->enum('type', ['Poster','Flyer','Video','Social','Billboard']);
            $table->string('url_or_hash', 250)->nullable();
            $table->boolean('approved')->default(false)->nullable();
            $table->timestamp('approval_ts')->nullable();
            $table->timestamp('takedown_ts')->nullable();
            $table->timestamps(0);
        });

        Schema::create('campaign_event', function (Blueprint $table) {
            $table->string('event_id', 36)->primary();
            $table->string('election_id', 36);
            $table->enum('subject_type', ['Candidate','List','Party']);
            $table->string('subject_id', 36);
            $table->string('name', 150);
            $table->timestamp('start_ts')->nullable();
            $table->timestamp('end_ts')->nullable();
            $table->string('venue', 200)->nullable();
            $table->timestamps(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_event');
        Schema::dropIfExists('campaign_material');
    }
};
