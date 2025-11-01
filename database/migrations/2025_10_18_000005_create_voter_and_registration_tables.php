<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('voter')) {
            return;
        }

        Schema::create('voter', function (Blueprint $table) {
            $table->string('voter_id', 36)->primary();
            $table->string('national_id', 20)->unique();
            $table->string('full_name_ar', 150);
            $table->string('full_name_en', 150)->nullable();
            $table->date('dob')->nullable();
            $table->enum('gender', ['M','F','Other'])->nullable();
            $table->string('religion_community', 60)->nullable();
            $table->string('domicile_district_code', 10)->nullable();
            $table->string('diaspora_country', 100)->nullable();
            $table->string('phone', 40)->nullable();
            $table->boolean('disability')->default(false);
            $table->enum('preferred_lang', ['ar','en','fr'])->default('ar');
            $table->timestamps(0);
        });

        Schema::create('voting_eligibility', function (Blueprint $table) {
            $table->string('elig_id', 36)->primary();
            $table->string('election_id', 36);
            $table->string('voter_id', 36);
            $table->string('zone_id', 36);
            $table->string('district_id', 36);
            $table->boolean('is_eligible');
            $table->text('reason')->nullable();
            $table->string('assigned_by_rule_version', 30)->nullable();
            $table->unique(['election_id', 'voter_id']);
            $table->foreign('election_id')->references('election_id')->on('election')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('voter_id')->references('voter_id')->on('voter')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('zone_id')->references('zone_id')->on('electoral_zone')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('district_id')->references('district_id')->on('district')->onDelete('restrict')->onUpdate('cascade');
            $table->timestamps(0);
        });

        Schema::create('registration', function (Blueprint $table) {
            $table->string('registration_id', 36)->primary();
            $table->string('election_id', 36);
            $table->string('voter_id', 36);
            $table->string('station_id', 36);
            $table->integer('sequence_no')->nullable();
            $table->timestamp('registered_at_ts')->nullable();
            $table->string('voting_status', 20)->default('Registered');
            $table->timestamp('voting_timestamp')->nullable();
            $table->unique(['election_id', 'voter_id']);
            $table->foreign('election_id')->references('election_id')->on('election')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('voter_id')->references('voter_id')->on('voter')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('station_id')->references('station_id')->on('polling_station')->onDelete('restrict')->onUpdate('cascade');
            $table->timestamps(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registration');
        Schema::dropIfExists('voting_eligibility');
        Schema::dropIfExists('voter');
    }
};
