<?php

// database/migrations/YYYY_MM_DD_HHMMSS_create_reports_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('bin_id'); 
            $table->string('issue_type', 100);
            $table->text('comments')->nullable();
            $table->string('photo_path')->nullable();
            $table->enum('status', ['New', 'In Progress', 'Resolved'])->default('New'); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};