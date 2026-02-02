<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AttendanceExport;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $selectedDate = $request->get('date', today()->toDateString());

        // Get attendance records for the selected date with student information
        $attendances = Attendance::with('student')
            ->forDate($selectedDate)
            ->orderBy('student_id')
            ->paginate(20);

        // Get statistics for the selected date
        $stats = [
            'total' => Attendance::forDate($selectedDate)->count(),
            'present' => Attendance::forDate($selectedDate)->present()->count(),
            'absent' => Attendance::forDate($selectedDate)->absent()->count(),
            'late' => Attendance::forDate($selectedDate)->late()->count(),
        ];

        return view('admin.attendance.index', compact('attendances', 'selectedDate', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students = Student::orderBy('name')->get();
        $selectedDate = today()->toDateString();

        return view('admin.attendance.create', compact('students', 'selectedDate'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'attended' => 'required|boolean',
            'check_in_time' => 'nullable|date_format:H:i',
            'notes' => 'nullable|string|max:500',
        ]);

        // Check if attendance already exists for this student on this date
        $existingAttendance = Attendance::where('student_id', $request->student_id)
            ->whereDate('date', $request->date)
            ->first();

        if ($existingAttendance) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'سجل الحضور لهذا الطالب في هذا التاريخ موجود بالفعل');
        }

        $attendanceData = [
            'student_id' => $request->student_id,
            'date' => $request->date,
            'attended' => $request->attended,
            'notes' => $request->notes,
        ];

        // Set check-in time and calculate late status if present
        if ($request->attended) {
            $checkInTime = $request->check_in_time ?: now()->format('H:i');
            $attendanceData['check_in_time'] = $checkInTime;

            // Calculate if late
            $cutoffTime = Carbon::createFromFormat('H:i', Attendance::LATE_CUTOFF_TIME);
            $checkInCarbon = Carbon::createFromFormat('H:i', $checkInTime);
            $attendanceData['is_late'] = $checkInCarbon->greaterThan($cutoffTime);
        }

        Attendance::create($attendanceData);

        return redirect()->route('admin.attendance.index', ['date' => $request->date])
            ->with('success', 'تم إضافة سجل الحضور بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(Attendance $attendance)
    {
        $attendance->load('student');
        return view('admin.attendance.show', compact('attendance'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Attendance $attendance)
    {
        $students = Student::orderBy('name')->get();
        return view('admin.attendance.edit', compact('attendance', 'students'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Attendance $attendance)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'attended' => 'required|boolean',
            'check_in_time' => 'nullable|date_format:H:i',
            'notes' => 'nullable|string|max:500',
        ]);

        // Check if attendance already exists for another student on this date (if student_id changed)
        if ($request->student_id != $attendance->student_id) {
            $existingAttendance = Attendance::where('student_id', $request->student_id)
                ->whereDate('date', $request->date)
                ->where('id', '!=', $attendance->id)
                ->first();

            if ($existingAttendance) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'سجل الحضور لهذا الطالب في هذا التاريخ موجود بالفعل');
            }
        }

        $attendanceData = [
            'student_id' => $request->student_id,
            'date' => $request->date,
            'attended' => $request->attended,
            'notes' => $request->notes,
        ];

        // Set check-in time and calculate late status if present
        if ($request->attended) {
            $checkInTime = $request->check_in_time ?: $attendance->check_in_time ?: now()->format('H:i');
            $attendanceData['check_in_time'] = $checkInTime;

            // Calculate if late
            $cutoffTime = Carbon::createFromFormat('H:i', Attendance::LATE_CUTOFF_TIME);
            $checkInCarbon = Carbon::createFromFormat('H:i', $checkInTime);
            $attendanceData['is_late'] = $checkInCarbon->greaterThan($cutoffTime);
        } else {
            $attendanceData['check_in_time'] = null;
            $attendanceData['is_late'] = false;
        }

        $attendance->update($attendanceData);

        return redirect()->route('admin.attendance.index', ['date' => $request->date])
            ->with('success', 'تم تحديث سجل الحضور بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Attendance $attendance)
    {
        $date = $attendance->date;
        $attendance->delete();

        return redirect()->route('admin.attendance.index', ['date' => $date])
            ->with('success', 'تم حذف سجل الحضور بنجاح');
    }

    /**
     * Quick attendance marking for today
     */
    public function quickMark(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'status' => 'required|in:present,absent',
        ]);

        $today = today();
        $student = Student::findOrFail($request->student_id);

        // Find or create attendance record for today
        $attendance = Attendance::firstOrCreate(
            [
                'student_id' => $request->student_id,
                'date' => $today,
            ],
            [
                'attended' => false,
                'is_late' => false,
            ]
        );

        if ($request->status === 'present') {
            $attendance->markPresent();
        } else {
            $attendance->markAbsent();
        }

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الحضور بنجاح',
            'status' => $attendance->status,
            'status_class' => $attendance->status_class,
        ]);
    }

    /**
     * Generate attendance report for a date range
     */
    public function report(Request $request)
    {
        $startDate = $request->get('start_date', today()->subDays(7)->toDateString());
        $endDate = $request->get('end_date', today()->toDateString());

        $attendances = Attendance::with('student')
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'desc')
            ->orderBy('student_id')
            ->paginate(50);

        // Generate statistics
        $stats = [
            'total_records' => Attendance::whereBetween('date', [$startDate, $endDate])->count(),
            'total_present' => Attendance::whereBetween('date', [$startDate, $endDate])->present()->count(),
            'total_absent' => Attendance::whereBetween('date', [$startDate, $endDate])->absent()->count(),
            'total_late' => Attendance::whereBetween('date', [$startDate, $endDate])->late()->count(),
        ];

        return view('admin.attendance.report', compact('attendances', 'startDate', 'endDate', 'stats'));
    }

    /**
     * Export attendance to Excel for a given date range
     */
    public function export(Request $request)
    {
        $startDate = $request->get('start_date', today()->subDays(7)->toDateString());
        $endDate = $request->get('end_date', today()->toDateString());

        // Basic validation and normalization
        if (Carbon::parse($startDate)->gt(Carbon::parse($endDate))) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $fileName = sprintf('attendance_%s_%s.xlsx', $startDate, $endDate);
        return Excel::download(new AttendanceExport($startDate, $endDate), $fileName);
    }
}
