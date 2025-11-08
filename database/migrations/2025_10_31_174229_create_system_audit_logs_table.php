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
        // DISABLED - system_audit_log table not in current schema
        return;
        
        /*
        Schema::create('system_audit_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action'); // create, update, delete, login, logout, etc.
            $table->string('entity_type')->nullable(); // Election, Voter, Candidate, etc.
            $table->string('entity_id')->nullable(); // ID of the affected entity
            $table->json('old_values')->nullable(); // Before changes
            $table->json('new_values')->nullable(); // After changes
            $table->ipAddress('ip_address');
            $table->text('user_agent')->nullable();
            $table->text('description')->nullable(); // Human-readable description
            $table->timestamps();
            
            // Indexes for performance
            $table->index('user_id');
            $table->index('action');
            $table->index('entity_type');
            $table->index('created_at');
        });
        */
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('system_audit_logs');
    }
};
