<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoutePlan extends Model
{
    protected $fillable = [
        'user_id',
        'bin_id',
        'issue_type',
        'comments',
        'photo_path',
        'status',
        // ...
    ];
}
