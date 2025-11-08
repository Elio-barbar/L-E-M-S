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
            $table->string('batch_id', 36);
            $table->string('counted_by_staff_id', 36)->nullable(); // NEW: FK to staff
            $table->timestamp('count_ts')->nullable(); // NEW: counting timestamp
            $table->date('count_date')->nullable(); // NEW: counting date
            $table->text('remarks')->nullable();
            $table->string('signed_protocol_url', 250)->nullable();
            $table->enum('status', ['draft','verified','final','disputed'])->default('draft'); // NEW: count status
            $table->foreign('batch_id')->references('batch_id')->on('vote_batch')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('counted_by_staff_id')->references('staff_id')->on('staff')->onDelete('set null')->onUpdate('cascade');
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
