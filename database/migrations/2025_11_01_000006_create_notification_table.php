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
        Schema::create('notification', function (Blueprint $table) {
            $table->uuid('notif_id')->primary();
            $table->foreignUuid('election_id')->nullable()->constrained('election', 'election_id')->nullOnDelete();
            $table->enum('audience', ['Voter', 'Candidate', 'List', 'Staff', 'Observer', 'All'])->default('All');
            $table->enum('channel', ['SMS', 'Email', 'Push', 'Letter'])->default('Email');
            $table->string('subject', 200);
            $table->text('body');
            $table->timestamp('scheduled_ts')->nullable();
            $table->timestamp('sent_ts')->nullable();
            $table->enum('status', ['Planned', 'Sent', 'Failed'])->default('Planned');
            $table->json('stats_json')->nullable()->comment('Delivery statistics');
            $table->timestamps();
            
            // Indexes
            $table->index('election_id');
            $table->index('audience');
            $table->index('status');
            $table->index('scheduled_ts');
            $table->index('sent_ts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification');
    }
};
