<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bin extends Model
{
    use HasFactory;

    // Based on your controller logic/migrations:
    // 1. The primary key is a string (e.g., 'B001').
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    
    // 2. The primary key is NOT auto-incrementing.
    public $incrementing = false;

    // 3. Define the columns that can be mass assigned.
    protected $fillable = [
        'id', 
        'location', 
        'latitude', 
        'longitude', 
        'status', 
        'last_checked',
    ];

    // Optional: If you want to use Carbon to automatically cast 'last_checked' as a DateTime object
    protected $casts = [
        'last_checked' => 'datetime',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    // Define relationship: A Bin can have many Reports filed against it.
    public function reports()
    {
        return $this->hasMany(Report::class, 'bin_id');
    }
}