<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Junction table for media_report and tags relationship.
     * Normalizes the tags_json field from media_report table.
     */
    public function up(): void
    {
        Schema::create('media_tag', function (Blueprint $table) {
            $table->char('media_id', 36);
            $table->unsignedInteger('tag_id');
            
            $table->primary(['media_id', 'tag_id']);
            $table->foreign('media_id')
                  ->references('media_id')
                  ->on('media_report')
                  ->onDelete('cascade');
            $table->foreign('tag_id')
                  ->references('tag_id')
                  ->on('tags')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media_tag');
    }
};
