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
            if (!Schema::hasColumn('user', 'candidate_id')) {
                $table->char('candidate_id', 36)->nullable()->after('party_id');
                // Add index for performance
                $table->index('candidate_id');
                // Add foreign key constraint
                $table->foreign('candidate_id')->references('candidate_id')->on('candidate')->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user', function (Blueprint $table) {
            if (Schema::hasColumn('user', 'candidate_id')) {
                $table->dropForeign(['candidate_id']);
                $table->dropColumn('candidate_id');
            }
        });
    }
};
