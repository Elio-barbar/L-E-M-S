<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('donor')) {
            return;
        }

        Schema::create('donor', function (Blueprint $table) {
            $table->string('donor_id', 36)->primary();
            $table->enum('type', ['Person','Org']);
            $table->string('name', 150);
            $table->string('nat_id_or_regno', 40)->nullable();
            $table->string('country', 100)->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('email', 150)->nullable();
            $table->timestamps(0);
        });

        Schema::create('donation', function (Blueprint $table) {
            $table->string('donation_id', 36)->primary();
            $table->string('election_id', 36);
            $table->string('donor_id', 36);
            $table->string('candidate_id', 36)->nullable();
            $table->string('list_id', 36)->nullable();
            $table->string('party_id', 36)->nullable();
            $table->decimal('amount', 14, 2);
            $table->char('currency', 3);
            $table->enum('method', ['Cash','Bank','Online','InKind']);
            $table->date('date_received')->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->enum('compliance_status', ['Pending','Compliant','Breach'])->nullable();
            $table->text('notes')->nullable();
            // Foreign keys: We will add strict FKs in MySQL-only migration. For SQLite tests, factories create related rows.
            $table->timestamps(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donation');
        Schema::dropIfExists('donor');
    }
};
