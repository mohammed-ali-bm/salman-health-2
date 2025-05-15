<?php

use Illuminate\Support\Facades\Route;
use App\Models\Student;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/attendance', function () {
    return view('attendance');
});

Route::get('/materials', function () {
    return view('materials');
});

Route::get('/announcements', function () {
    return view('announcements');
});

// Student Card routes
Route::get('/generate-cards', [App\Http\Controllers\StudentCardController::class, 'generate']);
Route::get('/student-card/{student}', [App\Http\Controllers\StudentCardController::class, 'view']);
Route::get('/student-cards', function () {
    $students = Student::whereNotNull('card_src')->get();
    return view('student-cards', ['students' => $students]);
});
