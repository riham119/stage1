<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absence extends Model
{
    protected $fillable = [
        'employee_id',
        'day',
        'month',
        'year',
        'type'
    ]; 
}