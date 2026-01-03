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
        Schema::create('delegate_voter_assignments', function (Blueprint $table) {
            $table->string('assignment_id', 36)->primary();
            $table->string('user_id', 36); // The Delegate
            $table->string('voter_id', 36);
            $table->string('election_id', 36);
            $table->string('status', 20)->default('assigned'); // assigned, contacted, confirmed
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('user_id')->on('user')->onDelete('cascade');
            $table->foreign('voter_id')->references('voter_id')->on('voter')->onDelete('cascade');
            $table->foreign('election_id')->references('election_id')->on('election')->onDelete('cascade');
            
            $table->unique(['user_id', 'voter_id', 'election_id'], 'unique_delegate_voter_assignment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delegate_voter_assignments');
    }
};
