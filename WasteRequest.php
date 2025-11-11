<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WasteRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'worker_id',
        'waste_type',
        'location',
        'preferred_date',
        'status',
        'completed_at',
        'worker_notes'
    ];

    protected $casts = [
        'preferred_date' => 'datetime',
        'completed_at' => 'datetime',
    ];

    // Customer relationship
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    // Worker relationship
    public function worker() {
        return $this->belongsTo(User::class, 'worker_id');
    }
}