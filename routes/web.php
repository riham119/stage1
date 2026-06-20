<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AbsenceController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/ 


Route::get('/', function () {

    return view('/Dashbrd');
});
Route::get('/Dashbrd', [DashboardController::class, 'index']);

Route::get('/departments', [DepartmentController::class, 'index']);
Route::post('/departments', [DepartmentController::class, 'store']);


Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/departments', [DepartmentController::class, 'index'])->name('departments');

Route::get('/attendance', [AttendanceController::class, 'index'])
    ->name('attendance');



Route::post('/absences', [AbsenceController::class, 'store']);