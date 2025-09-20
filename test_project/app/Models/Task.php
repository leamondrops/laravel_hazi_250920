<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
        protected $fillable = [
        'title',
        'description',
        'end_date',
        'user_id',
        'status',
    ];
}
