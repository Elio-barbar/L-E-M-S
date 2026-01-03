<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('governorate')) {
            return;
        }

        Schema::create('governorate', function (Blueprint $table) {
            $table->string('gov_id', 36)->primary();
            $table->string('code', 10)->unique();
            $table->string('name_ar', 100);
            $table->string('name_en', 100);
            $table->timestamps(0);
        });

        Schema::create('district', function (Blueprint $table) {
            $table->string('district_id', 36)->primary();
            $table->string('gov_id', 36);
            $table->string('code', 10)->unique();
            $table->string('name_ar', 100);
            $table->string('name_en', 100);
            $table->foreign('gov_id')->references('gov_id')->on('governorate')->onDelete('restrict')->onUpdate('cascade');
            $table->timestamps(0);
        });

        Schema::create('city', function (Blueprint $table) {
            $table->string('city_id', 36)->primary();
            $table->string('district_id', 36);
            $table->string('name_ar', 120);
            $table->string('name_en', 120);
            $table->boolean('is_capital')->default(false);
            $table->foreign('district_id')->references('district_id')->on('district')->onDelete('cascade')->onUpdate('cascade');
            $table->timestamps(0);
        });

        Schema::create('electoral_zone', function (Blueprint $table) {
            $table->string('zone_id', 36)->primary();
            $table->string('code', 10)->unique();
            $table->string('name_ar', 120);
            $table->string('name_en', 120);
            $table->integer('seats_total')->nullable();
            $table->boolean('diaspora_allowed')->default(false);
            // seats_by_community_json removed - now normalized in zone_community_seat table
        });

        Schema::create('polling_center', function (Blueprint $table) {
            $table->string('center_id', 36)->primary();
            $table->string('district_id', 36);
            $table->string('code', 50)->unique();
            $table->string('name', 150);
            $table->text('address')->nullable();
            $table->decimal('geo_lat', 9, 6)->nullable();
            $table->decimal('geo_lng', 9, 6)->nullable();
            $table->enum('type', ['Local','Diaspora','SpecialNeeds'])->default('Local');
            $table->integer('capacity')->nullable();
            $table->string('contact_phone', 30)->nullable();
            $table->foreign('district_id')->references('district_id')->on('district')->onDelete('restrict')->onUpdate('cascade');
            $table->timestamps(0);
        });

        Schema::create('polling_station', function (Blueprint $table) {
            $table->string('station_id', 36)->primary();
            $table->string('center_id', 36);
            $table->string('code', 50);
            $table->integer('station_no');
            $table->integer('capacity')->nullable();
            $table->boolean('accessibility')->default(false);
            $table->unique(['center_id','station_no']);
            $table->foreign('center_id')->references('center_id')->on('polling_center')->onDelete('cascade')->onUpdate('cascade');
            $table->timestamps(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('polling_station');
        Schema::dropIfExists('polling_center');
        Schema::dropIfExists('electoral_zone');
        Schema::dropIfExists('city');
        Schema::dropIfExists('district');
        Schema::dropIfExists('governorate');
    }
};
