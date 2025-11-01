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
        Schema::create('adjudication', function (Blueprint $table) {
            $table->string('adj_id', 36)->primary();
            $table->string('complaint_id', 36);
            $table->enum('body', ['StationCmte', 'DistrictCmte', 'NationalCmte', 'Court']);
            $table->string('decision', 200)->nullable();
            $table->timestamp('decision_ts')->nullable();
            $table->text('notes')->nullable();
            $table->string('attachments_url', 250)->nullable();
            $table->foreign('complaint_id')->references('complaint_id')->on('complaint')->onDelete('cascade')->onUpdate('cascade');
            $table->timestamps(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adjudication');
    }
};
