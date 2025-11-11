<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;
    
    // Define the columns that can be mass assigned
    protected $fillable = [
        'user_id',
        'content', 
        'rating', // Optional rating field
    ];

    // Define relationship: Feedback belongs to a user (the customer)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}