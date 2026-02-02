<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\Attendance;

use function Illuminate\Log\log;
use Illuminate\Support\Facades\Log;

class ScannerController extends Controller
{
    /**
     * Show the scanner login form
     */
    public function showLoginForm()
    {
        if (Auth::guard('scanner')->check()) {
            return redirect()->route('scanner.dashboard');
        }

        return view('auth.scanner-login');
    }

    /**
     * Handle scanner login request
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::guard('scanner')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('scanner.dashboard'));
        }

        return back()->with('error', 'اسم المستخدم أو كلمة المرور غير صحيحة')->withInput();
    }

    /**
     * Handle scanner logout request
     */
    public function logout(Request $request)
    {
        Auth::guard('scanner')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('scanner.login');
    }

    /**
     * Show scanner dashboard
     */
    public function dashboardPage()
    {
        return view('scanner.dashboard');
    }

    /**
     * Debug endpoint to test attendance system
     * Remove this in production
     */
    public function debugAttendance(Request $request)
    {
        if (!app()->isLocal()) {
            abort(404);
        }

        $students = Student::limit(5)->get();
        $todayAttendance = Attendance::with('student')->whereDate('date', today())->get();

        return response()->json([
            'students_count' => Student::count(),
            'sample_students' => $students->map(function ($s) {
                return [
                    'id' => $s->id,
                    'name' => $s->name,
                    'id_number' => $s->id_number,
                    'token' => $s->token ? substr($s->token, 0, 10) . '...' : null,
                    'has_token' => !empty($s->token)
                ];
            }),
            'today_attendance_count' => $todayAttendance->count(),
            'today_attendance' => $todayAttendance->map(function ($a) {
                return [
                    'student_name' => $a->student->name ?? 'Unknown',
                    'attended' => $a->attended,
                    'check_in_time' => $a->check_in_time,
                    'is_late' => $a->is_late,
                    'status' => $a->status
                ];
            }),
            'late_cutoff_time' => Attendance::LATE_CUTOFF_TIME
        ]);
    }

    /**
     * Mark attendance by QR code token
     */
    public function markAttendanceByToken(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
        ]);

        try {
            // Find student by token
            $student = Student::where('token', $request->token)->first();

            if (!$student) {
                Log::warning('Student not found for token: ' . $request->token);
                return response()->json([
                    'success' => false,
                    'message' => 'الطالب غير موجود - تأكد من صحة الرمز المميز'
                ], 404);
            }

            // Check if already attended today
            $today = today();
            $attendance = Attendance::where('student_id', $student->id)
                ->whereDate('date', $today)
                ->first();

            if ($attendance && $attendance->attended) {
                return response()->json([
                    'success' => false,
                    'message' => 'الطالب ' . $student->name . ' مسجل حضوره مسبقاً اليوم'
                ]);
            }

            // Create or update attendance record
            if (!$attendance) {
                $attendance = new Attendance([
                    'student_id' => $student->id,
                    'date' => $today,
                ]);
            }

            $attendance->markPresent();

            return response()->json([
                'success' => true,
                'message' => 'تم تسجيل حضور الطالب ' . $student->name . ' بنجاح',
                'student' => [
                    'name' => $student->name,
                    'id_number' => $student->id_number,
                    'check_in_time' => $attendance->formatted_check_in_time
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error marking attendance by token: ' . $e->getMessage(), [
                'token' => $request->token,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء تسجيل الحضور: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark attendance by student ID
     */
    public function markAttendanceById(Request $request)
    {
        $request->validate([
            'student_id' => 'required|integer',
        ]);



        $request->student_id = $request->student_id + 1;


        try {
            // Find student by ID number (not database ID)
            $student = Student::where('id', $request->student_id)->first();

            if (!$student) {
                Log::warning('Student not found for ID: ' . $request->student_id);
                return response()->json([
                    'success' => false,
                    'message' => 'الطالب غير موجود - تأكد من صحة الرقم الجامعي'
                ], 404);
            }

            // Check if already attended today
            $today = today();
            $attendance = Attendance::where('student_id', $student->id)
                ->whereDate('date', $today)
                ->first();

            if ($attendance && $attendance->attended) {
                return response()->json([
                    'success' => false,
                    'message' => 'الطالب ' . $student->name . ' مسجل حضوره مسبقاً اليوم'
                ]);
            }

            // Create or update attendance record
            if (!$attendance) {
                $attendance = new Attendance([
                    'student_id' => $student->id,
                    'date' => $today,
                ]);
            }

            $attendance->markPresent();

            return response()->json([
                'success' => true,
                'message' => 'تم تسجيل حضور الطالب ' . $student->name . ' بنجاح',
                'student' => [
                    'name' => $student->name,
                    'id_number' => $student->id_number,
                    'check_in_time' => $attendance->formatted_check_in_time
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error marking attendance by ID: ' . $e->getMessage(), [
                'student_id' => $request->student_id,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء تسجيل الحضور: ' . $e->getMessage()
            ], 500);
        }
    }
}
