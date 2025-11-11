<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    
    // Add the $casts property here
    protected $casts = [
        'date' => 'date', // This line converts the 'date' column to a Carbon instance
        // 'time' => 'datetime', // Optional: If you use the time column, you can cast it too
    ];

    protected $fillable = [
        'worker_id',
        'customer_id',
        'location',
        'waste_type',
        'date',
        'time',
        'status'
    ];

    // Relationships
    public function worker() {
        return $this->belongsTo(User::class, 'worker_id');
    }

    public function customer() {
        return $this->belongsTo(User::class, 'customer_id');
    }
}