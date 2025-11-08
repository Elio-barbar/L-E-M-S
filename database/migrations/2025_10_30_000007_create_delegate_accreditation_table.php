<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * DISABLED: This table is commented out in the SQL schema.
     * Not needed now, can be added later if required.
     */
    public function up(): void
    {
        // DISABLED - delegate_accreditation table not in current schema
        return;
        
        /*
        if (Schema::hasTable('delegate_accreditation')) {
            return;
        }

        Schema::create('delegate_accreditation', function (Blueprint $table) {
            $table->string('acc_id', 36)->primary();
            $table->string('election_id', 36);
            $table->string('list_id', 36)->nullable();
            $table->string('issuing_auth', 120)->nullable();
            $table->string('badge_no', 40)->nullable()->unique();
            $table->timestamp('valid_from')->nullable();
            $table->timestamp('valid_to')->nullable();
            $table->foreign('election_id')->references('election_id')->on('election')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('list_id')->references('list_id')->on('list')->onDelete('cascade')->onUpdate('cascade');
            $table->timestamps(0);
        });
        */
    }

    public function down(): void
    {
        // Schema::dropIfExists('delegate_accreditation');
    }
};
