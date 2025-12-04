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
        Schema::table('user', function (Blueprint $table) {
            if (!Schema::hasColumn('user', 'party_id')) {
                $table->char('party_id', 36)->nullable()->after('status');
                // We add index for performance
                $table->index('party_id');
                // We add foreign key constraint
                $table->foreign('party_id')->references('party_id')->on('party')->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user', function (Blueprint $table) {
            if (Schema::hasColumn('user', 'party_id')) {
                $table->dropForeign(['party_id']);
                $table->dropColumn('party_id');
            }
        });
    }
};
