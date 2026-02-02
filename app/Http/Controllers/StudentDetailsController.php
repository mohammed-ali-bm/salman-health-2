<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudentDetail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StudentDetailsController extends Controller
{
    /**
     * Show the form for creating/editing student details.
     */
    public function edit()
    {
        $student = Auth::guard('student')->user();
        $details = $student->details ?? new StudentDetail();

        return view('student.details.edit', compact('student', 'details'));
    }

    /**
     * Store or update student details.
     */
    public function update(Request $request)
    {
        $student = Auth::guard('student')->user();

        $request->validate([
            'full_name_arabic' => 'required|string|max:255',
            'full_name_english' => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
            'birth_date' => 'required|date|before:today',
            'nationality' => 'required|string|max:100',
            'mobile_number' => 'required|string|regex:/^[0-9+\-\s()]+$/|max:20',
            'email' => 'required|email|max:255',
            'qualification' => 'required|string|max:255',
            'classification_number' => 'nullable|string|max:100',
        ], [
            'full_name_arabic.required' => 'الاسم الرباعي مطلوب',
            'full_name_english.required' => 'الاسم الرباعي بالإنجليزية مطلوب',
            'full_name_english.regex' => 'الاسم بالإنجليزية يجب أن يحتوي على أحرف إنجليزية فقط',
            'birth_date.required' => 'تاريخ الميلاد مطلوب',
            'birth_date.before' => 'تاريخ الميلاد يجب أن يكون قبل اليوم',
            'nationality.required' => 'الجنسية مطلوبة',
            'mobile_number.required' => 'رقم الجوال مطلوب',
            'mobile_number.regex' => 'رقم الجوال غير صحيح',
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'البريد الإلكتروني غير صحيح',
            'qualification.required' => 'المؤهل مطلوب',
        ]);

        // Create or update student details
        $details = $student->details ?? new StudentDetail();
        $details->student_id = $student->id;
        $details->fill($request->only([
            'full_name_arabic',
            'full_name_english',
            'birth_date',
            'nationality',
            'mobile_number',
            'email',
            'qualification',
            'classification_number'
        ]));

        // Update completion status
        $details->updateCompletionStatus();

        return redirect()
            ->route('student.dashboard')
            ->with('success', 'تم حفظ بياناتك بنجاح!');
    }

    /**
     * Check if student needs to complete profile
     */
    public function checkProfileCompletion()
    {
        $student = Auth::guard('student')->user();

        if (!$student->hasCompletedProfile()) {
            return redirect()
                ->route('student.details.edit')
                ->with('info', 'يرجى إكمال بياناتك الشخصية أولاً');
        }

        return redirect()->route('student.dashboard');
    }
}
