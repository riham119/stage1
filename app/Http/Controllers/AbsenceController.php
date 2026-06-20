<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

namespace App\Http\Controllers;

use App\Models\Absence;
use Illuminate\Http\Request;
class AbsenceController extends Controller
{
  

public function store(Request $request)
{
    $absence = Absence::create([
        'employee_id' => $request->employee_id,
        'day' => $request->day,
        'month' => date('m'),
        'year' => date('Y'),
        'type' => $request->type,
    ]);

    return response()->json($absence);
}
}
