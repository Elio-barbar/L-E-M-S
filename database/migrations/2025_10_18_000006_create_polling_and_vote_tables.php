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
            $table->string('national_id', 20)->unique();
            $table->string('full_name', 150);
            $table->enum('role_type', ['Manager','Clerk','Security','IT']);
            $table->json('trainings_json')->nullable();
            $table->string('contact_phone', 30)->nullable();
            $table->string('email', 150)->nullable();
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

        Schema::create('voting_machine', function (Blueprint $table) {
            $table->string('machine_id', 36)->primary();
            $table->string('vendor', 80)->nullable();
            $table->string('model', 80)->nullable();
            $table->string('serial_no', 80)->unique();
            $table->enum('type', ['Electronic','PaperAssist']);
            $table->string('firmware_ver', 40)->nullable();
            $table->timestamp('last_service_ts')->nullable();
            $table->enum('status', ['Ready','InUse','Fault','Decommissioned'])->default('Ready');
            $table->string('station_id', 36)->nullable();
            $table->string('seal_no', 40)->nullable();
            $table->foreign('station_id')->references('station_id')->on('polling_station')->onDelete('set null')->onUpdate('cascade');
            $table->timestamps(0);
        });

        Schema::create('ballot', function (Blueprint $table) {
            $table->string('ballot_id', 36)->primary();
            $table->string('election_id', 36);
            $table->string('zone_id', 36);
            $table->integer('design_version');
            $table->json('security_features_json')->nullable();
            $table->enum('type', ['Paper','Electronic']);
            $table->foreign('election_id')->references('election_id')->on('election')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('zone_id')->references('zone_id')->on('electoral_zone')->onDelete('restrict')->onUpdate('cascade');
            $table->timestamps(0);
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
            $table->string('list_id', 36)->nullable();
            $table->string('preferential_candidate_id', 36)->nullable();
            $table->integer('preference_rank')->nullable();
            $table->timestamp('recorded_ts')->useCurrent();
            $table->integer('voter_age_at_vote')->nullable();
            $table->enum('voter_gender', ['M','F','Other'])->nullable();
            $table->string('voter_religion', 60)->nullable();
            $table->string('voter_district', 36)->nullable();
            $table->string('voter_city', 36)->nullable();
            $table->enum('method', ['Paper','Electronic','Assisted']);
            $table->boolean('is_valid')->default(true);
            $table->string('invalid_reason', 120)->nullable();
            $table->foreign('batch_id')->references('batch_id')->on('vote_batch')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('ballot_id')->references('ballot_id')->on('ballot')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('list_id')->references('list_id')->on('list')->onDelete('set null')->onUpdate('cascade');
            $table->foreign('preferential_candidate_id')->references('candidate_id')->on('candidate')->onDelete('set null')->onUpdate('cascade');
            $table->foreign('voter_district')->references('district_id')->on('district')->onDelete('set null')->onUpdate('cascade');
            $table->foreign('voter_city')->references('city_id')->on('city')->onDelete('set null')->onUpdate('cascade');
            $table->timestamps(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vote');
        Schema::dropIfExists('vote_batch');
        Schema::dropIfExists('ballot');
        Schema::dropIfExists('voting_machine');
        Schema::dropIfExists('staff_assignment');
        Schema::dropIfExists('staff');
    }
};
