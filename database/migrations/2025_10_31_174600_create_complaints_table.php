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
        Schema::create('complaint', function (Blueprint $table) {
            $table->string('complaint_id', 36)->primary();
            $table->string('election_id', 36);
            $table->enum('filed_by_type', ['Voter', 'Candidate', 'List', 'Observer', 'Staff'])->nullable();
            $table->string('filed_by_ref', 36)->nullable();
            $table->string('filed_by', 36)->nullable(); // User ID who filed
            $table->string('station_id', 36)->nullable();
            $table->string('polling_station_id', 36)->nullable();
            $table->timestamp('filed_ts')->useCurrent();
            $table->timestamp('filed_at')->nullable();
            $table->enum('category', ['Fraud', 'Violence', 'Intimidation', 'Procedural', 'Equipment', 'Other'])->nullable();
            $table->string('complaint_type', 100)->nullable();
            $table->string('complainant_name', 150)->nullable();
            $table->string('complainant_contact', 50)->nullable();
            $table->text('description');
            $table->string('evidence_url', 250)->nullable();
            $table->json('evidence')->nullable();
            $table->enum('status', ['pending', 'under_review', 'resolved', 'escalated', 'dismissed', 'Received', 'UnderReview', 'Resolved', 'Escalated'])->default('pending');
            $table->enum('priority', ['low', 'medium', 'high', 'critical', 'Low', 'Medium', 'High', 'Critical'])->nullable();
            $table->foreign('election_id')->references('election_id')->on('election')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('station_id')->references('station_id')->on('polling_station')->onDelete('set null')->onUpdate('cascade');
            $table->foreign('polling_station_id')->references('station_id')->on('polling_station')->onDelete('set null')->onUpdate('cascade');
            $table->foreign('filed_by')->references('id')->on('users')->onDelete('set null')->onUpdate('cascade');
            $table->timestamps(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaint');
    }
};
