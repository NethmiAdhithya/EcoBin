<?php

// database/migrations/YYYY_MM_DD_HHMMSS_create_feedback_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feedback', function (Blueprint $table) {
            $table->id();
            // Foreign key linking feedback to a customer/user
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            $table->text('content');
            $table->unsignedTinyInteger('rating')->nullable(); // Optional: A rating score (1-5)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feedback');
    }
};
