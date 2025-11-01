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
        Schema::create('count_record', function (Blueprint $table) {
            $table->string('count_id', 36)->primary();
            $table->string('batch_id', 36)->nullable();
            $table->json('list_votes_json')->nullable();
            $table->json('candidate_pref_votes_json')->nullable();
            $table->integer('invalid_count')->default(0);
            $table->text('remarks')->nullable();
            $table->string('signed_protocol_url', 250)->nullable();
            $table->timestamps(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('count_record');
    }
};
