<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Bin; // <--- FIX: Import the Bin Model
use App\Models\User;

class Report extends Model
{
    use HasFactory;
    
    // Define the columns that can be mass assigned
    protected $fillable = [
        'user_id', 
        'bin_id', 
        'issue_type', 
        'comments', 
        'photo_path',
        'status', 
    ];

    // Define relationship: A report belongs to a user (the customer)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    // Define relationship: A report refers to a specific bin
    public function bin()
    {
        // Now 'Bin::class' is correctly recognized
        return $this->belongsTo(Bin::class, 'bin_id'); 
    }

    public function worker()
    {
        return $this->belongsTo(User::class, 'worker_id'); // <-- THIS IS THE MISSING RELATIONSHIP
    }
}