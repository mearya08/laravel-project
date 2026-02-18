<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory;
    protected $fillable = [
        'package_name',
        'username',
        'phone',
        'email',
        'no_of_rooms',
        'check_in',
        'check_out',
    ];
}


