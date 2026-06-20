<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
   public function index()
{
    $employees = DB::table('employees')->get();

    $absences = Absence::where('month', date('n'))
        ->where('year', date('Y'))
        ->get();

    return view('attendance', compact('employees','absences'));
}

 
}