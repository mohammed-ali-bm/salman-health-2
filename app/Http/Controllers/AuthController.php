<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Student;
use App\Models\Material;
use App\Models\Attendance;

class AuthController extends Controller
{
    /**
     * Show the login form
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect('/');
        }

        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->with('error', 'اسم المستخدم أو كلمة المرور غير صحيحة')->withInput();
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Authenticate student by mobile number
     */
    public function loginByMobile(Request $request)
    {
        $request->validate([
            'mobile' => 'required|string|regex:#^0?5[0-9]{8}$#',
        ]);

        try {
            $mobile = $request->mobile;
            $mobileCandidates = [$mobile];

            // Accept both saved formats (with/without leading zero).
            if (preg_match('/^05[0-9]{8}$/', $mobile)) {
                $mobileCandidates[] = substr($mobile, 1); // 05xxxxxxxx -> 5xxxxxxxx
            } elseif (preg_match('/^5[0-9]{8}$/', $mobile)) {
                $mobileCandidates[] = '0' . $mobile; // 5xxxxxxxx -> 05xxxxxxxx
            }

            // Find student by mobile number
            $student = Student::whereIn('mobile', array_unique($mobileCandidates))
                ->orderBy('id', 'desc')
                ->first();

            if (!$student) {
                return response()->json([
                    'success' => false,
                    'message' => 'رقم الهاتف غير مسجل في النظام'
                ], 404);
            }

            // Login the student
            Auth::guard('student')->login($student);

            return response()->json([
                'success' => true,
                'message' => 'تم تسجيل الدخول بنجاح',
                'student' => [
                    'name' => $student->name,
                    'id_number' => $student->id_number,
                    'mobile' => $student->mobile
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء تسجيل الدخول'
            ], 500);
        }
    }

    /**
     * Show student dashboard
     */
    public function studentDashboard()
    {
        $student = Auth::guard('student')->user();

        if (!$student) {
            return redirect()->route('special.announcement');
        }

        // Get student's attendance records
        $attendanceRecords = Attendance::where('student_id', $student->id)
            ->orderBy('date', 'desc')
            ->paginate(10);

        // Get attendance statistics
        $totalAttendance = Attendance::where('student_id', $student->id)->count();
        $presentDays = Attendance::where('student_id', $student->id)->where('attended', true)->count();
        $absentDays = Attendance::where('student_id', $student->id)->where('attended', false)->count();
        $lateDays = Attendance::where('student_id', $student->id)->where('is_late', true)->count();

        // Get available materials
        $materials = Material::orderBy('created_at', 'desc')->get();

        // Calculate attendance percentage
        $attendancePercentage = $totalAttendance > 0 ? round(($presentDays / $totalAttendance) * 100, 1) : 0;

        // Check if student has sufficient attendance to view marks (minimum 5 attendance days)
        $canViewMarks = $presentDays >= 5;

        return view('student.dashboard', compact(
            'student',
            'attendanceRecords',
            'totalAttendance',
            'presentDays',
            'absentDays',
            'lateDays',
            'materials',
            'attendancePercentage',
            'canViewMarks'
        ));
    }

    /**
     * Handle student logout
     */
    public function studentLogout(Request $request)
    {
        Auth::guard('student')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('special.announcement');
    }

    /**
     * Download or view material file for students
     */
    public function downloadMaterialFile(Request $request, Material $material, $index)
    {
        // Get the authenticated student
        $student = Auth::guard('student')->user();

        if (!$student) {
            abort(401, 'غير مخول للوصول');
        }

        // Get the files list from the material
        $files = $material->files_list;

        // Check if the file index exists
        if (!isset($files[$index])) {
            abort(404, 'الملف غير موجود');
        }

        $file = $files[$index];
        $filename = $file['filename'];
        $originalName = $file['original_name'];

        // Check if file exists in storage
        $filePath = 'materials/' . $filename;
        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'الملف غير موجود على الخادم');
        }

        // Get file content and mime type
        $fileContent = Storage::disk('public')->get($filePath);
        $fullPath = Storage::disk('public')->path($filePath);
        $mimeType = mime_content_type($fullPath) ?: 'application/octet-stream';

        // Check if this is a view request
        $isView = $request->has('view');

        if ($isView) {
            // Return file for viewing (inline display)
            return response($fileContent)
                ->header('Content-Type', $mimeType)
                ->header('Content-Disposition', 'inline; filename="' . $originalName . '"')
                ->header('Content-Length', strlen($fileContent));
        } else {
            // Return file for download
            return response($fileContent)
                ->header('Content-Type', $mimeType)
                ->header('Content-Disposition', 'attachment; filename="' . $originalName . '"')
                ->header('Content-Length', strlen($fileContent));
        }
    }
}
