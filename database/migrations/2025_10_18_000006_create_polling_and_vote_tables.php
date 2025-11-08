<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('staff')) {
            return;
        }

        Schema::create('staff', function (Blueprint $table) {
            $table->string('staff_id', 36)->primary();
            $table->string('user_id', 36)->nullable(); // NEW: FK to user table
            $table->string('national_id', 20)->unique();
            // UPDATED: Split names into first, middle, last for AR and EN
            $table->string('first_name_ar', 50)->nullable();
            $table->string('middle_name_ar', 50)->nullable();
            $table->string('last_name_ar', 50)->nullable();
            $table->string('first_name_en', 50);
            $table->string('middle_name_en', 50)->nullable();
            $table->string('last_name_en', 50);
            $table->enum('role_type', ['Manager','Clerk','Security','IT']);
            $table->string('contact_phone', 30)->nullable();
            $table->string('email', 150)->nullable();
            $table->foreign('user_id')->references('user_id')->on('user')->onDelete('set null')->onUpdate('cascade');
            $table->timestamps(0);
        });

        Schema::create('staff_assignment', function (Blueprint $table) {
            $table->string('staff_asg_id', 36)->primary();
            $table->string('election_id', 36);
            $table->string('station_id', 36);
            $table->string('staff_id', 36);
            $table->enum('duty', ['Opening','Voting','Counting','IT','Security']);
            $table->timestamp('shift_start_ts')->nullable();
            $table->timestamp('shift_end_ts')->nullable();
            $table->foreign('election_id')->references('election_id')->on('election')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('station_id')->references('station_id')->on('polling_station')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('staff_id')->references('staff_id')->on('staff')->onDelete('cascade')->onUpdate('cascade');
            $table->timestamps(0);
        });

        // REMOVED: voting_machine table (commented out in SQL schema - not needed now)

        Schema::create('ballot', function (Blueprint $table) {
            $table->string('ballot_id', 36)->primary();
            $table->string('election_id', 36);
            $table->string('zone_id', 36);
            $table->integer('design_version');
            $table->text('security_features')->nullable(); // UPDATED: Changed from JSON to TEXT
            $table->enum('type', ['Paper', 'Electronic'])->default('Paper'); // UPDATED: Added type field
            $table->foreign('election_id')->references('election_id')->on('election')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('zone_id')->references('zone_id')->on('electoral_zone')->onDelete('restrict')->onUpdate('cascade');
        });

        Schema::create('vote_batch', function (Blueprint $table) {
            $table->string('batch_id', 36)->primary();
            $table->string('station_id', 36);
            $table->string('ballot_id', 36);
            $table->timestamp('opened_ts')->nullable();
            $table->timestamp('closed_ts')->nullable();
            $table->integer('batch_no');
            $table->string('sealed_bag_no', 40)->nullable();
            $table->unique(['station_id','batch_no']);
            $table->foreign('station_id')->references('station_id')->on('polling_station')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('ballot_id')->references('ballot_id')->on('ballot')->onDelete('restrict')->onUpdate('cascade');
            $table->timestamps(0);
        });

        Schema::create('vote', function (Blueprint $table) {
            $table->string('vote_id', 36)->primary();
            $table->string('batch_id', 36);
            $table->string('ballot_id', 36)->nullable();
            $table->string('voter_id', 36)->nullable(); // NEW: FK to voter table
            $table->string('list_id', 36)->nullable();
            $table->string('preferential_candidate_id', 36)->nullable();
            $table->timestamp('recorded_ts')->useCurrent();
            $table->boolean('is_valid')->default(true);
            $table->string('invalid_reason', 120)->nullable();
            $table->foreign('batch_id')->references('batch_id')->on('vote_batch')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('ballot_id')->references('ballot_id')->on('ballot')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('voter_id')->references('voter_id')->on('voter')->onDelete('set null')->onUpdate('cascade');
            $table->foreign('list_id')->references('list_id')->on('list')->onDelete('set null')->onUpdate('cascade');
            $table->foreign('preferential_candidate_id')->references('candidate_id')->on('candidate')->onDelete('set null')->onUpdate('cascade');
            $table->timestamps(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vote');
        Schema::dropIfExists('vote_batch');
        Schema::dropIfExists('ballot');
        // Schema::dropIfExists('voting_machine'); // REMOVED
        Schema::dropIfExists('staff_assignment');
        Schema::dropIfExists('staff');
    }
};
