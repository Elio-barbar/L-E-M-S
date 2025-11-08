<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Normalizes the list_votes_json field from count_record table.
     * Stores the manually entered vote total for each LIST in a specific batch.
     */
    public function up(): void
    {
        Schema::create('count_list_total', function (Blueprint $table) {
            $table->char('count_id', 36);
            $table->char('list_id', 36);
            $table->integer('vote_count');
            
            $table->primary(['count_id', 'list_id']);
            $table->foreign('count_id')
                  ->references('count_id')
                  ->on('count_record')
                  ->onDelete('cascade');
            $table->foreign('list_id')
                  ->references('list_id')
                  ->on('list')
                  ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('count_list_total');
    }
};
