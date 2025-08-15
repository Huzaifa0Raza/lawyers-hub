<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{

    protected $fillable = [
        'lawyer', 'category', 'name', 'email', 'phone', 'date', 'time', 'message'
    ];
}


