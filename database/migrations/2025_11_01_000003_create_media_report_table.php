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
        Schema::create('media_report', function (Blueprint $table) {
            $table->uuid('media_id')->primary();
            $table->foreignUuid('election_id')->constrained('election', 'election_id')->restrictOnDelete();
            $table->string('outlet_name', 150)->nullable();
            $table->string('headline', 250);
            $table->string('url', 250)->nullable();
            $table->timestamp('publish_ts')->nullable();
            $table->enum('sentiment', ['Neg', 'Neu', 'Pos'])->default('Neu');
            // REMOVED: tags_json (now using media_tag junction table)
            $table->timestamps();
            
            // Indexes
            $table->index('election_id');
            $table->index('sentiment');
            $table->index('publish_ts');
            $table->index('outlet_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media_report');
    }
};
