<?php

use Illuminate\Support\Facades\Route;
use App\Models\Student;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\ScannerController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\CertificateController;
use Illuminate\Support\Facades\Auth;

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



Route::get('/announcement', function () {
    return view('special-announcement');
})->name('special.announcement');





Route::get('/', function () {
    return view('special-announcement');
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

// Certificate routes
Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
Route::post('/certificates/search', [CertificateController::class, 'search'])->name('certificates.search');
Route::get('/certificates/download/{filename}', [CertificateController::class, 'download'])->name('certificates.download');

// Auth routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/student/attendance/{token}', function ($token) {
    $student = \App\Models\Student::where('token', $token)->firstOrFail();
    // return view('student-welcome', ['student' => $student]);

    //

    Auth::guard("student")->login($student);
    return redirect()->route('student.dashboard');
})->name('student.attendance');

// Student Authentication by Mobile
Route::post('/student/login-mobile', [AuthController::class, 'loginByMobile'])->name('student.login.mobile');

// Student Dashboard (protected)
Route::get('/student/dashboard', [AuthController::class, 'studentDashboard'])->name('student.dashboard')->middleware(['auth:student', \App\Http\Middleware\CheckStudentProfile::class]);

// Student material download
Route::get('/student/material/{material}/file/{index}', [AuthController::class, 'downloadMaterialFile'])->name('student.material.download')->middleware('auth:student');

// Student logout
Route::post('/student/logout', [AuthController::class, 'studentLogout'])->name('student.logout')->middleware('auth:student');

// Student details management
Route::middleware('auth:student')->prefix('student')->name('student.')->group(function () {
    Route::get('/details/edit', [App\Http\Controllers\StudentDetailsController::class, 'edit'])->name('details.edit');
    Route::put('/details/update', [App\Http\Controllers\StudentDetailsController::class, 'update'])->name('details.update');
    Route::get('/profile/check', [App\Http\Controllers\StudentDetailsController::class, 'checkProfileCompletion'])->name('profile.check');
});

// Student Card routes
Route::get('/generate-cards', [App\Http\Controllers\StudentCardController::class, 'generate']);
Route::get('/student-card/{student}', [App\Http\Controllers\StudentCardController::class, 'view']);
Route::get('/student-card/{student}/download', [App\Http\Controllers\StudentCardController::class, 'download'])->name('student.card.download');
Route::get('/student-cards', function () {
    $students = Student::whereNotNull('card_src')->get();
    return view('student-cards', ['students' => $students]);
});

// Public card check routes
Route::get('/check-card', [App\Http\Controllers\StudentCardController::class, 'showCardCheckForm'])->name('card.check');
Route::post('/check-card', [App\Http\Controllers\StudentCardController::class, 'checkCardByMobile'])->name('card.check.submit');

// Student Signature routes - protected by auth middleware
Route::middleware('auth')->group(function () {
    Route::get('/signatures', [App\Http\Controllers\StudentSignatureController::class, 'lookupForm'])->name('signatures.lookup');
    Route::post('/signatures/find', [App\Http\Controllers\StudentSignatureController::class, 'findStudent'])->name('signatures.find');
    Route::get('/signatures/{student}/pad', [App\Http\Controllers\StudentSignatureController::class, 'signaturePad'])->name('signatures.pad');
    Route::post('/signatures/{student}/store', [App\Http\Controllers\StudentSignatureController::class, 'storeSignature'])->name('signatures.store');
    Route::get('/signatures/{student}/success', [App\Http\Controllers\StudentSignatureController::class, 'success'])->name('signatures.success');

    // Student search routes
    Route::get('/student/search', [App\Http\Controllers\StudentSignatureController::class, 'showSearchForm'])->name('students.search');
    Route::post('/student/search', [App\Http\Controllers\StudentSignatureController::class, 'searchStudents'])->name('students.search.submit');
});

// Admin Authentication routes (not protected)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->name('login.submit');
});

// Admin protected routes
Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

    // Materials management
    Route::resource('materials', MaterialController::class);
    Route::delete('/materials/{material}/files/{fileIndex}', [MaterialController::class, 'removeFile'])->name('materials.removeFile');

    // Attendance management
    Route::resource('attendance', AttendanceController::class);
    Route::get('/attendance-report', [AttendanceController::class, 'report'])->name('attendance.report');
    Route::get('/attendance-export', [AttendanceController::class, 'export'])->name('attendance.export');
    Route::post('/attendance/quick-mark', [AttendanceController::class, 'quickMark'])->name('attendance.quickMark');

    // Scanner management
    Route::resource('scanners', App\Http\Controllers\Admin\ScannerController::class);

    // Students management
    // Import routes must come BEFORE resource routes to avoid route conflicts
    Route::get('/students/import', [App\Http\Controllers\Admin\StudentController::class, 'showImportForm'])->name('students.import.form');
    Route::post('/students/import', [App\Http\Controllers\Admin\StudentController::class, 'import'])->name('students.import');
    Route::get('/students/import/template', [App\Http\Controllers\Admin\StudentController::class, 'downloadImportTemplate'])->name('students.import.template');
    Route::get('/students/export', [App\Http\Controllers\Admin\StudentController::class, 'export'])->name('students.export');

    Route::resource('students', App\Http\Controllers\Admin\StudentController::class);
    Route::post('/students/{student}/regenerate-token', [App\Http\Controllers\Admin\StudentController::class, 'regenerateToken'])->name('students.regenerateToken');
    Route::post('/students/bulk-action', [App\Http\Controllers\Admin\StudentController::class, 'bulkAction'])->name('students.bulkAction');


    // Admin account management
    Route::get('/account/edit', [AdminController::class, 'showAccountForm'])->name('account.edit');
    Route::put('/account/update', [AdminController::class, 'updateAccount'])->name('account.update');

    // Temporary routes for testing/seeding
    Route::get('/temp/mark-all-attended', [AdminController::class, 'showMarkAllForm'])->name('temp.mark-all-form');
    Route::post('/temp/mark-all-attended', [AdminController::class, 'markAllStudentsAttended'])->name('temp.mark-all-attended');
    Route::get('/temp/mark-absent', [AdminController::class, 'showMarkAbsencesForm'])->name('temp.mark-absent-form');
    Route::post('/temp/mark-absent', [AdminController::class, 'markAbsencesForDate'])->name('temp.mark-absent');
    Route::get('/temp/adjust-attendance', [AdminController::class, 'showAttendanceAdjustmentForm'])->name('temp.adjust-attendance-form');
    Route::post('/temp/adjust-attendance', [AdminController::class, 'adjustAttendanceRecords'])->name('temp.adjust-attendance');

    // System monitoring
    Route::get('/system/stats', [AdminController::class, 'systemStats'])->name('system.stats');
});

// Scanner Authentication routes (not protected)
Route::prefix('scanner')->name('scanner.')->group(function () {
    Route::get('/login', [ScannerController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [ScannerController::class, 'login'])->name('login.submit');
});

// Scanner protected routes
Route::prefix('scanner')->name('scanner.')->middleware('auth:scanner')->group(function () {
    Route::get('/dashboard', [ScannerController::class, 'dashboardPage'])->name('dashboard');
    Route::post('/logout', [ScannerController::class, 'logout'])->name('logout');

    // Attendance marking endpoints
    Route::post('/mark-attendance/token', [ScannerController::class, 'markAttendanceByToken'])->name('mark.token');
    Route::post('/mark-attendance/id', [ScannerController::class, 'markAttendanceById'])->name('mark.id');

    // Debug endpoint (local environment only)
    Route::get('/debug-attendance', [ScannerController::class, 'debugAttendance'])->name('debug.attendance');
});
