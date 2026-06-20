<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
 

    public $timestamps = false;

     protected $fillable = [
    'department_name',
    'description',
    'number_of_members',
    'department_manager',
    'icon_color',
    'bar_color'
    
];
}