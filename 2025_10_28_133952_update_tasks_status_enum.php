<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update ENUM to include 'assigned'
        DB::statement("ALTER TABLE tasks MODIFY COLUMN status ENUM('pending','assigned','completed') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert ENUM to previous state
        DB::statement("ALTER TABLE tasks MODIFY COLUMN status ENUM('pending','completed') DEFAULT 'pending'");
    }
};
