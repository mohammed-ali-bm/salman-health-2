<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Imports\StudentsImport;
use App\Exports\StudentsImportTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Student::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('name_en', 'like', "%{$search}%")
                    ->orWhere('id_number', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%");
            });
        }

        // Filter by registration status
        if ($request->filled('status')) {
            $status = $request->get('status');
            if ($status === 'registered') {
                $query->whereNotNull('signature_type');
            } elseif ($status === 'unregistered') {
                $query->whereNull('signature_type');
            }
        }

        // Filter by signature type
        if ($request->filled('signature_type')) {
            $query->where('signature_type', $request->get('signature_type'));
        }

        // Filter by fingerprint status
        if ($request->filled('fingerprint')) {
            $fingerprint = $request->get('fingerprint');
            if ($fingerprint === 'with_fingerprint') {
                $query->whereNotNull('fingerprint_position');
            } elseif ($fingerprint === 'without_fingerprint') {
                $query->whereNull('fingerprint_position');
            }
        }

        // Sort order
        $sortBy = $request->get('sort', 'created_at');
        $sortOrder = $request->get('order', 'desc');

        if (in_array($sortBy, ['name', 'id_number', 'created_at'])) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->latest();
        }

        // Get the query for statistics before pagination
        $statsQuery = clone $query;

        $students = $query->paginate(10)->withQueryString();

        // Get statistics for the current filtered results
        $totalFiltered = $statsQuery->count();
        $registeredFiltered = (clone $statsQuery)->whereNotNull('signature_type')->count();
        $fingerprintFiltered = (clone $statsQuery)->whereNotNull('fingerprint_position')->count();

        return view('admin.students.index', compact(
            'students',
            'totalFiltered',
            'registeredFiltered',
            'fingerprintFiltered'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'id_number' => 'required|string|max:20|unique:students,id_number',
            'mobile' => 'nullable|string|max:15',
            'card_id' => 'nullable|string|max:255',
            'signature_type' => 'nullable|in:draw,upload,none',
            'fingerprint_position' => 'nullable|string|max:50',
        ]);

        $data = $request->only([
            'name',
            'name_en',
            'id_number',
            'mobile',
            'card_id',
            'signature_type',
            'fingerprint_position'
        ]);

        // Generate a unique token for the student
        $data['token'] = bin2hex(random_bytes(16));

        $student = Student::create($data);

        return redirect()->route('admin.students.index')
            ->with('success', 'تم إضافة الطالب بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        // Get attendance statistics using the correct fields
        $attendanceStats = [
            'total' => $student->attendances()->count(),
            'present' => $student->attendances()->where('attended', true)->count(),
            'absent' => $student->attendances()->where('attended', false)->count(),
            'late' => $student->attendances()->where('attended', true)->where('is_late', true)->count(),
        ];

        // Calculate attendance percentage
        $attendanceStats['percentage'] = $attendanceStats['total'] > 0
            ? round(($attendanceStats['present'] / $attendanceStats['total']) * 100, 1)
            : 0;

        // Get recent attendance records
        $recentAttendance = $student->attendances()
            ->latest('date')
            ->latest('created_at')
            ->limit(10)
            ->get();

        return view('admin.students.show', compact('student', 'attendanceStats', 'recentAttendance'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        return view('admin.students.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'id_number' => 'required|string|max:20|unique:students,id_number,' . $student->id,
            'mobile' => 'nullable|string|max:15',
            'card_id' => 'nullable|string|max:255',
            'signature_type' => 'nullable|in:draw,upload,none',
            'fingerprint_position' => 'nullable|string|max:50',
        ]);

        $data = $request->only([
            'name',
            'name_en',
            'id_number',
            'mobile',
            'card_id',
            'signature_type',
            'fingerprint_position'
        ]);

        $student->update($data);

        return redirect()->route('admin.students.index')
            ->with('success', 'تم تحديث بيانات الطالب بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        // Delete associated signature file if exists
        if ($student->signature && Storage::disk('public')->exists($student->signature)) {
            Storage::disk('public')->delete($student->signature);
        }

        // Delete associated card image if exists
        if ($student->card_src && Storage::disk('public')->exists($student->card_src)) {
            Storage::disk('public')->delete($student->card_src);
        }

        $student->delete();

        return redirect()->route('admin.students.index')
            ->with('success', 'تم حذف الطالب بنجاح');
    }

    /**
     * Regenerate student token
     */
    public function regenerateToken(Student $student)
    {
        $student->update([
            'token' => bin2hex(random_bytes(16))
        ]);

        return redirect()->back()
            ->with('success', 'تم إنشاء رمز جديد للطالب بنجاح');
    }

    /**
     * Export students data to CSV
     */
    public function export(Request $request)
    {
        $query = Student::query();

        // Apply same filters as index method
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('name_en', 'like', "%{$search}%")
                    ->orWhere('id_number', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $status = $request->get('status');
            if ($status === 'registered') {
                $query->whereNotNull('signature_type');
            } elseif ($status === 'unregistered') {
                $query->whereNull('signature_type');
            }
        }

        if ($request->filled('signature_type')) {
            $query->where('signature_type', $request->get('signature_type'));
        }

        if ($request->filled('fingerprint')) {
            $fingerprint = $request->get('fingerprint');
            if ($fingerprint === 'with_fingerprint') {
                $query->whereNotNull('fingerprint_position');
            } elseif ($fingerprint === 'without_fingerprint') {
                $query->whereNull('fingerprint_position');
            }
        }

        $students = $query->get();

        $csvData = [];
        $csvData[] = [
            'اسم الطالب',
            'الاسم بالإنجليزية',
            'رقم الهوية',
            'رقم الجوال',
            'رقم البطاقة',
            'نوع التوقيع',
            'موضع البصمة',
            'رمز الطالب',
            'تاريخ التسجيل'
        ];

        foreach ($students as $student) {
            $csvData[] = [
                $student->name,
                $student->name_en ?: '',
                $student->id_number,
                $student->mobile ?: '',
                $student->card_id ?: '',
                $student->signature_type ?: '',
                $student->fingerprint_position ?: '',
                $student->token,
                $student->created_at ? $student->created_at->format('Y-m-d H:i:s') : ''
            ];
        }

        $filename = 'students_export_' . date('Y_m_d_H_i_s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($csvData) {
            $file = fopen('php://output', 'w');

            // Add BOM for UTF-8
            fwrite($file, "\xEF\xBB\xBF");

            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Bulk operations on students (future enhancement)
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,regenerate_tokens,mark_attended',
            'student_ids' => 'required|array|min:1',
            'student_ids.*' => 'exists:students,id'
        ]);

        $action = $request->input('action');
        $studentIds = $request->input('student_ids');
        $count = 0;

        switch ($action) {
            case 'delete':
                $count = Student::whereIn('id', $studentIds)->count();
                Student::whereIn('id', $studentIds)->delete();
                return redirect()->back()->with('success', "تم حذف {$count} طالب بنجاح");

            case 'regenerate_tokens':
                foreach ($studentIds as $id) {
                    Student::where('id', $id)->update(['token' => bin2hex(random_bytes(16))]);
                    $count++;
                }
                return redirect()->back()->with('success', "تم إنشاء رموز جديدة لـ {$count} طالب");

            default:
                return redirect()->back()->with('error', 'عملية غير مدعومة');
        }
    }

    /**
     * Show the import form
     */
    public function showImportForm()
    {
        return view('admin.students.import');
    }

    /**
     * Import students from Excel file
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240', // Max 10MB
            'update_existing' => 'nullable|boolean',
        ], [
            'file.required' => 'يرجى اختيار ملف للاستيراد',
            'file.mimes' => 'يجب أن يكون الملف بصيغة Excel (xlsx, xls) أو CSV',
            'file.max' => 'حجم الملف يجب أن لا يتجاوز 10 ميجابايت',
        ]);

        try {
            $updateExisting = $request->boolean('update_existing', false);
            $import = new StudentsImport($updateExisting);

            Excel::import($import, $request->file('file'));

            $results = $import->getResults();

            // Build success message
            $messages = [];
            if ($results['imported'] > 0) {
                $messages[] = "تم إضافة {$results['imported']} طالب جديد";
            }
            if ($results['updated'] > 0) {
                $messages[] = "تم تحديث {$results['updated']} طالب";
            }
            if ($results['skipped'] > 0) {
                $messages[] = "تم تخطي {$results['skipped']} صف";
            }

            $successMessage = implode('، ', $messages);

            // If there are no imports at all
            if ($results['imported'] === 0 && $results['updated'] === 0) {
                return redirect()->route('admin.students.import.form')
                    ->with('warning', 'لم يتم استيراد أي طلاب. تأكد من صحة بنية الملف.')
                    ->with('import_errors', $results['errors'])
                    ->with('import_results', $results);
            }

            return redirect()->route('admin.students.index')
                ->with('success', $successMessage)
                ->with('import_results', $results);

        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errors = [];

            foreach ($failures as $failure) {
                $errors[] = [
                    'row' => $failure->row(),
                    'messages' => $failure->errors(),
                ];
            }

            return redirect()->route('admin.students.import.form')
                ->with('error', 'فشل التحقق من بعض البيانات')
                ->with('import_errors', $errors);

        } catch (\Exception $e) {
            return redirect()->route('admin.students.import.form')
                ->with('error', 'حدث خطأ أثناء استيراد الملف: ' . $e->getMessage());
        }
    }

    /**
     * Download the import template
     */
    public function downloadImportTemplate()
    {
        return Excel::download(
            new StudentsImportTemplate(),
            'students_import_template.xlsx'
        );
    }
}
