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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            if (!Schema::hasColumn('tasks', 'worker_id')) {
                $table->foreignId('worker_id')->constrained('users')->onDelete('cascade');
            }
            if (!Schema::hasColumn('tasks', 'customer_id')) {
                $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
            }
            $table->string('location');
            $table->string('waste_type');
            $table->date('date');
            $table->time('time');
            $table->enum('status', ['pending', 'assigned', 'completed'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
