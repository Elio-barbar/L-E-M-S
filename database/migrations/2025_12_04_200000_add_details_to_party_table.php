<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('party', function (Blueprint $table) {
            $table->string('leader', 120)->nullable()->after('founded_on');
            $table->string('ideology', 100)->nullable()->after('leader');
        });
    }

    public function down(): void
    {
        Schema::table('party', function (Blueprint $table) {
            $table->dropColumn(['leader', 'ideology']);
        });
    }
};
