<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, we need to drop the existing check constraint in SQLite
        DB::statement('PRAGMA foreign_keys=off');
        
        // Create a temporary table with the new schema
        Schema::create('parcels_temp', function (Blueprint $table) {
            $table->id();
            $table->string('parcel_number');
            $table->string('agent_name');
            $table->string('agent_phone');
            $table->string('agent_id_number');
            $table->string('branch_name');
            $table->string('serial_number')->unique();
            $table->enum('status', ['pending', 'in_progress', 'delivered'])->default('pending');
            $table->string('sender_name')->nullable();
            $table->string('sender_phone')->nullable();
            $table->string('sender_id_number')->nullable();
            $table->text('sender_address')->nullable();
            $table->string('receiver_name')->nullable();
            $table->string('receiver_phone')->nullable();
            $table->string('receiver_id_number')->nullable();
            $table->text('receiver_address')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });

        // Copy data from old table to new table
        DB::statement('INSERT INTO parcels_temp (id, parcel_number, agent_name, agent_phone, agent_id_number, branch_name, serial_number, status, sender_name, sender_phone, sender_id_number, sender_address, receiver_name, receiver_phone, receiver_id_number, receiver_address, delivered_at, created_at, updated_at) 
            SELECT id, parcel_number, agent_name, agent_phone, agent_id_number, branch_name, serial_number, status, sender_name, sender_phone, sender_id_number, sender_address, receiver_name, receiver_phone, receiver_id_number, receiver_address, delivered_at, created_at, updated_at FROM parcels');

        // Drop old table and rename new one
        Schema::drop('parcels');
        Schema::rename('parcels_temp', 'parcels');
        
        DB::statement('PRAGMA foreign_keys=on');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to the original status values if needed
        DB::statement('PRAGMA foreign_keys=off');
        
        // Create a temporary table with the original schema
        Schema::create('parcels_temp', function (Blueprint $table) {
            $table->id();
            $table->string('parcel_number');
            $table->string('agent_name');
            $table->string('agent_phone');
            $table->string('agent_id_number');
            $table->string('branch_name');
            $table->string('serial_number')->unique();
            $table->enum('status', ['pending', 'delivered'])->default('pending');
            $table->string('sender_name')->nullable();
            $table->string('sender_phone')->nullable();
            $table->string('sender_id_number')->nullable();
            $table->text('sender_address')->nullable();
            $table->string('receiver_name')->nullable();
            $table->string('receiver_phone')->nullable();
            $table->string('receiver_id_number')->nullable();
            $table->text('receiver_address')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });

        // Copy data back, converting 'in_progress' to 'pending'
        DB::statement('INSERT INTO parcels_temp (id, parcel_number, agent_name, agent_phone, agent_id_number, branch_name, serial_number, status, sender_name, sender_phone, sender_id_number, sender_address, receiver_name, receiver_phone, receiver_id_number, receiver_address, delivered_at, created_at, updated_at) 
            SELECT id, parcel_number, agent_name, agent_phone, agent_id_number, branch_name, serial_number, 
                   CASE WHEN status = "in_progress" THEN "pending" ELSE status END as status,
                   sender_name, sender_phone, sender_id_number, sender_address, 
                   receiver_name, receiver_phone, receiver_id_number, receiver_address, 
                   delivered_at, created_at, updated_at 
            FROM parcels');

        // Drop current table and rename the temp one
        Schema::drop('parcels');
        Schema::rename('parcels_temp', 'parcels');
        
        DB::statement('PRAGMA foreign_keys=on');
    }
};
