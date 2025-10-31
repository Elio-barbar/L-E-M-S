<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('election')) {
            return;
        }

        Schema::create('election', function (Blueprint $table) {
            $table->string('election_id', 36)->primary();
            $table->string('code', 30)->unique();
            $table->string('name', 150);
            $table->enum('type', ['Parliamentary', 'By‑Election', 'Referendum']);
            $table->string('decree_no', 50)->nullable();
            $table->date('announcement_date')->nullable();
            $table->date('election_date')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->enum('status', ['Planned','Active','Suspended','Closed','Certified'])->default('Planned');
            $table->string('law_version', 30)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps(0);
        });

        Schema::create('election_phase', function (Blueprint $table) {
            $table->string('phase_id', 36)->primary();
            $table->string('election_id', 36);
            $table->enum('name', ['Registration','Campaign','Silence','Voting','Counting','Appeals','Certification']);
            $table->timestamp('start_ts')->nullable();
            $table->timestamp('end_ts')->nullable();
            $table->enum('status', ['Planned','Active','Closed'])->default('Planned');
            $table->text('remarks')->nullable();
            $table->foreign('election_id')->references('election_id')->on('election')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('election_phase');
        Schema::dropIfExists('election');
    }
};
