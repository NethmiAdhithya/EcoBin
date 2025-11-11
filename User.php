<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Customer relationships
    public function wasteRequests() 
    {
        return $this->hasMany(WasteRequest::class, 'customer_id');
    }

    // Worker relationships (for assigned tasks)
    public function assignedTasks()
    {
        return $this->hasMany(\App\Models\Task::class, 'worker_id');
    }
}