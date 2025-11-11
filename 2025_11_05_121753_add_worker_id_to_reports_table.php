<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            
            // FIX: Only add worker_id if it doesn't already exist
            if (!Schema::hasColumn('reports', 'worker_id')) {
                 // Add the worker_id column (nullable, unsigned integer)
                 $table->foreignId('worker_id')->nullable()->constrained('users')->after('user_id'); 
            } else {
            }
            
            // We assume the 'status' column is still missing, so we keep this code.
            if (!Schema::hasColumn('reports', 'status')) {
                 // Add a status column for tracking if it's pending/assigned/resolved
                 $table->string('status')->default('Pending')->after('comments'); 
            }
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            // Drop columns only if they exist
            if (Schema::hasColumn('reports', 'worker_id')) {
                // Remove the foreign key first before dropping the column
                $table->dropForeign(['worker_id']); 
                $table->dropColumn('worker_id');
            }
            if (Schema::hasColumn('reports', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};