<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Student extends Model
{
    protected $fillable = [
        'roll_number',
        'class',
        'section',
        'name',
        'email'    ];
}
