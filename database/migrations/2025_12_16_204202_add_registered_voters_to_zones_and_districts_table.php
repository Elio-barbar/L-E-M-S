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
        Schema::table('electoral_zone', function (Blueprint $table) {
            $table->integer('registered_voters')->nullable()->after('seats_total');
        });

        Schema::table('district', function (Blueprint $table) {
            $table->integer('registered_voters')->nullable()->after('name_en');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('electoral_zone', function (Blueprint $table) {
            $table->dropColumn('registered_voters');
        });

        Schema::table('district', function (Blueprint $table) {
            $table->dropColumn('registered_voters');
        });
    }
};
