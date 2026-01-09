<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name',
        'email', 
        'phone',
        'date_of_birth',
        'address'
    ];

    protected $casts = [
        'date_of_birth' => 'date'
    ];
}
