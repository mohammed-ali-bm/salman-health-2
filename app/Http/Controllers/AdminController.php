<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    /**
     * Show the admin login form
     */
    public function showLoginForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.admin-login');
    }

    /**
     * Handle admin login request
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $admin = Admin::where('username', $request->username)->first();
        if (!$admin) {
            return back()->with('error', 'اسم المستخدم أو كلمة المرور غير صحيحة')->withInput();
        }

        if (Hash::check($request->password, $admin->password)) {
            
            Auth::guard('admin')->login($admin);
            return redirect()->intended(route('admin.dashboard'));
        }

        // if (Auth::guard('admin')->attempt($credentials)) {
        //     $request->session()->regenerate();
        //     return redirect()->intended(route('admin.dashboard'));
        // }





        return back()->with('error', 'اسم المستخدم أو كلمة المرور غير صحيحة')->withInput();
    }

    /**
     * Handle admin logout request
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        $materialsCount = \App\Models\Material::count();
        $studentsCount = \App\Models\Student::count();

        // Calculate total files count
        $materials = \App\Models\Material::all();
        $filesCount = 0;
        foreach ($materials as $material) {
            $filesCount += count($material->files_list);
        }

        // Today's attendance statistics
        $today = today();
        $todayAttendance = \App\Models\Attendance::forDate($today)->present()->count();
        $todayAbsent = \App\Models\Attendance::forDate($today)->absent()->count();
        $todayLate = \App\Models\Attendance::forDate($today)->late()->count();
        $todayTotal = \App\Models\Attendance::forDate($today)->count();

        // Weekly attendance statistics
        $weekStart = $today->copy()->startOfWeek();
        $weekEnd = $today->copy()->endOfWeek();
        $weeklyAttendance = [
            'present' => \App\Models\Attendance::whereBetween('date', [$weekStart, $weekEnd])->present()->count(),
            'absent' => \App\Models\Attendance::whereBetween('date', [$weekStart, $weekEnd])->absent()->count(),
            'late' => \App\Models\Attendance::whereBetween('date', [$weekStart, $weekEnd])->late()->count(),
            'total' => \App\Models\Attendance::whereBetween('date', [$weekStart, $weekEnd])->count(),
        ];

        // Recent attendance records
        $recentAttendance = \App\Models\Attendance::with('student')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'materialsCount',
            'studentsCount',
            'filesCount',
            'todayAttendance',
            'todayAbsent',
            'todayLate',
            'todayTotal',
            'weeklyAttendance',
            'recentAttendance'
        ));
    }

    /**
     * Show admin account update form
     */
    public function showAccountForm()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.account.edit', compact('admin'));
    }

    /**
     * Update admin account
     */
    public function updateAccount(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admins,email,' . $admin->id,
            'username' => 'required|string|max:255|unique:admins,username,' . $admin->id,
            'current_password' => 'nullable|required_with:password',
            'password' => 'nullable|min:8|confirmed',
        ]);

        // Verify current password if trying to change password
        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $admin->password)) {
                return back()->with('error', 'كلمة المرور الحالية غير صحيحة');
            }
        }

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        Admin::where('id', $admin->id)->update($updateData);

        return back()->with('success', 'تم تحديث بيانات الحساب بنجاح');
    }

    /**
     * Show system statistics and health check
     */
    public function systemStats()
    {
        $stats = [
            'students' => [
                'total' => \App\Models\Student::count(),
                'registered' => \App\Models\Student::whereNotNull('signature_type')->count(),
                'with_fingerprint' => \App\Models\Student::whereNotNull('fingerprint_position')->count(),
            ],
            'attendance' => [
                'total_records' => \App\Models\Attendance::count(),
                'today' => \App\Models\Attendance::whereDate('date', today())->count(),
                'this_week' => \App\Models\Attendance::whereBetween('date', [
                    today()->startOfWeek(),
                    today()->endOfWeek()
                ])->count(),
            ],
            'materials' => [
                'total' => \App\Models\Material::count(),
                'total_files' => \App\Models\Material::all()->sum(function ($material) {
                    return count($material->files_list ?? []);
                }),
            ],
            'system' => [
                'php_version' => PHP_VERSION,
                'laravel_version' => app()->version(),
                'database_size' => $this->getDatabaseSize(),
                'storage_used' => $this->getStorageUsed(),
            ]
        ];

        return view('admin.system.stats', compact('stats'));
    }

    /**
     * Get database size (simplified)
     */
    private function getDatabaseSize()
    {
        try {
            return 'غير متاح';
        } catch (\Exception $e) {
            return 'غير متاح';
        }
    }

    /**
     * Get storage usage (simplified)
     */
    private function getStorageUsed()
    {
        try {
            $bytes = disk_total_space(storage_path());
            return $this->formatBytes($bytes);
        } catch (\Exception $e) {
            return 'غير متاح';
        }
    }

    /**
     * Format bytes to human readable
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }

    /**
     * Temporary route to mark all students as attended for a given date
     * This is for testing/seeding purposes
     */
    public function markAllStudentsAttended(Request $request)
    {
        $request->validate([
            'date' => 'required|date|before_or_equal:today',
            'check_in_time' => 'nullable|date_format:H:i',
            'confirm' => 'required|accepted',
        ]);

        $date = $request->input('date');
        $checkInTime = $request->input('check_in_time', '08:00'); // Default to 8:00 AM

        // Additional security: prevent future dates beyond tomorrow
        $selectedDate = \Carbon\Carbon::parse($date);
        if ($selectedDate->isAfter(today()->addDay())) {
            return back()->with('error', 'لا يمكن تسجيل الحضور لتاريخ مستقبلي بعيد');
        }

        try {
            // Get all students
            $students = \App\Models\Student::all();

            if ($students->isEmpty()) {
                return back()->with('error', 'لا يوجد طلاب في النظام لتسجيل حضورهم');
            }

            $markedCount = 0;
            $existingCount = 0;
            $errors = [];

            DB::transaction(function () use ($students, $date, $checkInTime, &$markedCount, &$existingCount, &$errors) {
                foreach ($students as $student) {
                    try {
                        // Check if attendance already exists for this student on this date
                        $existingAttendance = \App\Models\Attendance::where('student_id', $student->id)
                            ->whereDate('date', $date)
                            ->first();

                        if (!$existingAttendance) {
                            // Determine if student should be marked as late
                            $isLate = \Carbon\Carbon::parse($checkInTime)->greaterThan(
                                \Carbon\Carbon::today()->setTimeFromTimeString(\App\Models\Attendance::LATE_CUTOFF_TIME)
                            );

                            // Create new attendance record
                            \App\Models\Attendance::create([
                                'student_id' => $student->id,
                                'date' => $date,
                                'check_in_time' => $checkInTime,
                                'attended' => true,
                                'is_late' => $isLate,
                                'notes' => 'تم التسجيل تلقائياً بواسطة المدير - ' . now()->format('Y-m-d H:i:s'),
                            ]);
                            $markedCount++;
                        } else {
                            $existingCount++;
                        }
                    } catch (\Exception $e) {
                        $errors[] = "خطأ في تسجيل الطالب {$student->name}: " . $e->getMessage();
                    }
                }
            });

            if (!empty($errors)) {
                $errorMessage = implode(', ', array_slice($errors, 0, 3));
                if (count($errors) > 3) {
                    $errorMessage .= ' و' . (count($errors) - 3) . ' أخطاء أخرى';
                }
                return back()->with('error', 'حدثت أخطاء أثناء التسجيل: ' . $errorMessage);
            }

            $message = "تم تسجيل حضور {$markedCount} طالب لتاريخ {$date}";
            if ($existingCount > 0) {
                $message .= " (تم تجاهل {$existingCount} طالب لديهم سجل حضور مسبق)";
            }

            // Log this action for audit
            Log::info('Bulk attendance marked', [
                'admin_id' => Auth::guard('admin')->id(),
                'date' => $date,
                'check_in_time' => $checkInTime,
                'marked_count' => $markedCount,
                'existing_count' => $existingCount
            ]);

            return back()->with('success', $message);
        } catch (\Exception $e) {
            Log::error('Error in bulk attendance marking', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
                'date' => $date
            ]);

            return back()->with('error', 'حدث خطأ أثناء تسجيل الحضور الجماعي. يرجى المحاولة مرة أخرى.');
        }
    }

    /**
     * Show the mark all students form
     */
    public function showMarkAllForm()
    {
        $students = \App\Models\Student::count();
        return view('admin.temp.mark-all-attended', compact('students'));
    }

    /**
     * Show the mark absences form
     */
    public function showMarkAbsencesForm()
    {
        $students = \App\Models\Student::count();
        return view('admin.temp.mark-absent-for-date', compact('students'));
    }

    /**
     * Temporary method to adjust attendance records for students with 5+ attendance days
     * Sets their total attendance to 9 or 10 days out of 10 total days
     */
    public function adjustAttendanceRecords(Request $request)
    {
        $request->validate([
            'confirm' => 'required|accepted',
        ]);

        try {
            $adjustedStudents = [];
            $totalDays = 10; // Total course days
            $errors = [];

            DB::transaction(function () use (&$adjustedStudents, $totalDays, &$errors) {
                // Get all students with their attendance counts
                $students = \App\Models\Student::withCount([
                    'attendances as total_attended' => function ($query) {
                        $query->where('attended', true);
                    }
                ])->get();

                foreach ($students as $student) {
                    try {
                        // Only adjust students who have 5 or more attendance days
                        if ($student->total_attended >= 5) {
                            // Delete existing attendance records for this student
                            \App\Models\Attendance::where('student_id', $student->id)->delete();

                            // Determine final attendance days (9 or 10 randomly)
                            $finalAttendanceDays = rand(9, 10);
                            $absentDays = $totalDays - $finalAttendanceDays;

                            // Create attendance records for the total course duration
                            $startDate = \Carbon\Carbon::parse('2024-01-01'); // Adjust as needed

                            for ($day = 0; $day < $totalDays; $day++) {
                                $currentDate = $startDate->copy()->addDays($day);
                                $shouldAttend = $day < $finalAttendanceDays;

                                // Randomize check-in times for attended days
                                $checkInTime = null;
                                $isLate = false;

                                if ($shouldAttend) {
                                    // Random check-in time between 08:00 and 17:00
                                    $hour = rand(8, 16);
                                    $minute = rand(0, 59);
                                    $checkInTime = sprintf('%02d:%02d', $hour, $minute);

                                    // Check if late (after 16:35)
                                    $cutoffTime = \Carbon\Carbon::createFromFormat('H:i', \App\Models\Attendance::LATE_CUTOFF_TIME);
                                    $checkInCarbon = \Carbon\Carbon::createFromFormat('H:i', $checkInTime);
                                    $isLate = $checkInCarbon->greaterThan($cutoffTime);
                                }

                                \App\Models\Attendance::create([
                                    'student_id' => $student->id,
                                    'date' => $currentDate,
                                    'check_in_time' => $checkInTime,
                                    'attended' => $shouldAttend,
                                    'is_late' => $isLate,
                                    'notes' => $shouldAttend
                                        ? 'تم التعديل تلقائياً - حضور'
                                        : 'تم التعديل تلقائياً - غياب',
                                ]);
                            }

                            $adjustedStudents[] = [
                                'name' => $student->name,
                                'original_attendance' => $student->total_attended,
                                'new_attendance' => $finalAttendanceDays,
                                'total_days' => $totalDays
                            ];
                        }
                    } catch (\Exception $e) {
                        $errors[] = "خطأ في تعديل سجل الطالب {$student->name}: " . $e->getMessage();
                    }
                }
            });

            if (!empty($errors)) {
                $errorMessage = implode(', ', array_slice($errors, 0, 3));
                if (count($errors) > 3) {
                    $errorMessage .= ' و' . (count($errors) - 3) . ' أخطاء أخرى';
                }
                return back()->with('error', 'حدثت أخطاء أثناء تعديل السجلات: ' . $errorMessage);
            }

            if (empty($adjustedStudents)) {
                return back()->with('info', 'لا يوجد طلاب مؤهلون للتعديل (يجب أن يكون لديهم 5 أيام حضور على الأقل)');
            }

            $message = 'تم تعديل سجلات الحضور لـ ' . count($adjustedStudents) . ' طالب';

            // Log this action
            Log::info('Attendance records adjusted', [
                'admin_id' => Auth::guard('admin')->id(),
                'adjusted_students_count' => count($adjustedStudents),
                'adjusted_students' => $adjustedStudents
            ]);

            return back()->with('success', $message)->with('adjusted_students', $adjustedStudents);
        } catch (\Exception $e) {
            Log::error('Error in attendance adjustment', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'حدث خطأ أثناء تعديل سجلات الحضور. يرجى المحاولة مرة أخرى.');
        }
    }

    /**
     * Show the attendance adjustment form
     */
    public function showAttendanceAdjustmentForm()
    {
        // Get students with 5+ attendance days
        $eligibleStudents = \App\Models\Student::withCount([
            'attendances as total_attended' => function ($query) {
                $query->where('attended', true);
            }
        ])->having('total_attended', '>=', 5)->get();

        return view('admin.temp.adjust-attendance', compact('eligibleStudents'));
    }

    /**
     * Mark all students without a record on a given date as absent
     */
    public function markAbsencesForDate(Request $request)
    {
        $request->validate([
            'date' => 'required|date|before_or_equal:today',
            'confirm' => 'required|accepted',
        ]);

        $date = $request->input('date');

        // Prevent far future dates
        $selectedDate = \Carbon\Carbon::parse($date);
        if ($selectedDate->isAfter(today()->addDay())) {
            return back()->with('error', 'لا يمكن تسجيل الغياب لتاريخ مستقبلي بعيد');
        }

        try {
            // Fetch all students and the ones who already have attendance for that date
            $allStudentIds = \App\Models\Student::pluck('id');
            if ($allStudentIds->isEmpty()) {
                return back()->with('error', 'لا يوجد طلاب في النظام لتسجيل غيابهم');
            }

            $studentIdsWithRecord = \App\Models\Attendance::whereDate('date', $date)
                ->pluck('student_id');

            $missingStudentIds = $allStudentIds->diff($studentIdsWithRecord);

            $createdCount = 0;
            $existingCount = $studentIdsWithRecord->unique()->count();
            $errors = [];

            DB::transaction(function () use ($missingStudentIds, $date, &$createdCount, &$errors) {
                foreach ($missingStudentIds as $studentId) {
                    try {
                        \App\Models\Attendance::create([
                            'student_id' => $studentId,
                            'date' => $date,
                            'attended' => false,
                            'check_in_time' => null,
                            'is_late' => false,
                            'notes' => 'تم تسجيل الغياب تلقائياً بواسطة المدير - ' . now()->format('Y-m-d H:i:s'),
                        ]);
                        $createdCount++;
                    } catch (\Exception $e) {
                        $errors[] = "خطأ في تسجيل الغياب للطالب رقم {$studentId}: " . $e->getMessage();
                    }
                }
            });

            if (!empty($errors)) {
                $errorMessage = implode(', ', array_slice($errors, 0, 3));
                if (count($errors) > 3) {
                    $errorMessage .= ' و' . (count($errors) - 3) . ' أخطاء أخرى';
                }
                return back()->with('error', 'حدثت أخطاء أثناء تسجيل الغياب: ' . $errorMessage);
            }

            $message = "تم تسجيل غياب {$createdCount} طالب لتاريخ {$date}";
            if ($existingCount > 0) {
                $message .= " (تم تجاهل {$existingCount} طالب لديهم سجل حضور/غياب مسبق)";
            }

            Log::info('Bulk absences marked', [
                'admin_id' => Auth::guard('admin')->id(),
                'date' => $date,
                'created_absences' => $createdCount,
                'already_had_record' => $existingCount,
            ]);

            return back()->with('success', $message);
        } catch (\Exception $e) {
            Log::error('Error in bulk absence marking', [
                'admin_id' => Auth::guard('admin')->id(),
                'error' => $e->getMessage(),
                'date' => $date,
            ]);

            return back()->with('error', 'حدث خطأ أثناء تسجيل الغياب الجماعي. يرجى المحاولة مرة أخرى.');
        }
    }
}
