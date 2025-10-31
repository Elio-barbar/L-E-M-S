<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('party')) {
            return;
        }

        Schema::create('party', function (Blueprint $table) {
            $table->string('party_id', 36)->primary();
            $table->string('name', 150);
            $table->string('acronym', 30)->nullable();
            $table->string('registration_no', 50)->nullable();
            $table->string('ideology', 120)->nullable();
            $table->date('founded_on')->nullable();
            $table->text('hq_address')->nullable();
            $table->string('website', 200)->nullable();
            $table->timestamps(0);
        });

        Schema::create('alliance', function (Blueprint $table) {
            $table->string('alliance_id', 36)->primary();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->date('formed_on')->nullable();
            $table->date('dissolved_on')->nullable();
            $table->timestamps(0);
        });

        Schema::create('party_alliance', function (Blueprint $table) {
            $table->string('party_alliance_id', 36)->primary();
            $table->string('alliance_id', 36);
            $table->string('party_id', 36);
            $table->enum('role', ['Lead','Member'])->default('Member');
            $table->date('start_on')->nullable();
            $table->date('end_on')->nullable();
            $table->unique(['alliance_id','party_id','start_on']);
            $table->foreign('alliance_id')->references('alliance_id')->on('alliance')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('party_id')->references('party_id')->on('party')->onDelete('cascade')->onUpdate('cascade');
            $table->timestamps(0);
        });

        Schema::create('candidate', function (Blueprint $table) {
            $table->string('candidate_id', 36)->primary();
            $table->string('national_id', 20)->unique();
            $table->string('full_name_ar', 150);
            $table->string('full_name_en', 150)->nullable();
            $table->date('dob')->nullable();
            $table->enum('gender', ['M','F','Other'])->nullable();
            $table->string('religion_community', 60)->nullable();
            $table->text('bio')->nullable();
            $table->string('photo_url', 250)->nullable();
            $table->string('occupation', 120)->nullable();
            $table->string('education', 200)->nullable();
            $table->string('contact_email', 150)->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('website', 200)->nullable();
            $table->enum('status', ['Approved','Rejected','Withdrawn'])->default('Approved');
            $table->timestamps(0);
        });

        Schema::create('list', function (Blueprint $table) {
            $table->string('list_id', 36)->primary();
            $table->string('election_id', 36);
            $table->string('zone_id', 36);
            $table->string('name', 150);
            $table->string('slogan', 200)->nullable();
            $table->integer('list_no')->nullable();
            $table->string('party_id', 36)->nullable();
            $table->string('alliance_id', 36)->nullable();
            $table->string('submitting_agent_name', 150)->nullable();
            $table->string('deposit_receipt_no', 50)->nullable();
            $table->boolean('approved')->default(false);
            $table->string('color', 30)->nullable();
            $table->unique(['election_id','zone_id','list_no']);
            $table->unique(['election_id','zone_id','name']);
            // Foreign keys are added in a MySQL-only migration to avoid SQLite test failures
            $table->timestamps(0);
        });

        Schema::create('list_candidate', function (Blueprint $table) {
            $table->string('list_candidate_id', 36)->primary();
            $table->string('list_id', 36);
            $table->string('candidate_id', 36);
            $table->integer('order_on_list');
            $table->string('preferred_seat_quota_code', 40)->nullable();
            $table->boolean('eligibility_checked')->default(false);
            $table->text('disqualified_reason')->nullable();
            $table->unique(['list_id','order_on_list']);
            $table->unique(['list_id','candidate_id']);
            // Foreign keys for list_candidate are applied via the MySQL-only FK migration
            $table->timestamps(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('list_candidate');
        Schema::dropIfExists('list');
        Schema::dropIfExists('candidate');
        Schema::dropIfExists('party_alliance');
        Schema::dropIfExists('alliance');
        Schema::dropIfExists('party');
    }
};
