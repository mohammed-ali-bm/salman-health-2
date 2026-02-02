<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StudentSignatureController extends Controller
{
    /**
     * Show the form to lookup a student by ID
     */
    public function lookupForm()
    {
        return view('signatures.lookup');
    }

    /**
     * Find student by ID and show their information
     */
    public function findStudent(Request $request)
    {
        $request->validate([
            'student_id' => 'required'
        ]);

        $student = Student::where('id', ($request->student_id + 1))
            ->orWhere('card_id', $request->student_id)
            ->first();

        if (!$student) {
            return redirect()->back()
                ->with('error', 'لم يتم العثور على الطالب')
                ->withInput();
        }

        return view('signatures.confirm', compact('student'));
    }

    /**
     * Show the signature pad page for a specific student
     */
    public function signaturePad(Student $student)
    {
        return view('signatures.pad', compact('student'));
    }

    /**
     * Store the signature for a student
     */
    public function storeSignature(Request $request, Student $student)
    {
        $request->validate([
            'signature' => 'nullable',
            'signature_type' => 'required|in:signature,fingerprint'
        ]);

        // Get the base64 image data without the prefix
        // $image_parts = explode(";base64,", $request->signature);
        // $image_base64 = base64_decode($image_parts[1]);

        // Generate a unique filename
        // $filename = 'signatures/' . Str::uuid() . '.png';

        // Store the image
        // Storage::disk('public')->put($filename, $image_base64);

        // Update student signature with additional fingerprint data if applicable
        // $student->signature = $filename;
        $student->signature = "Fdsfdsjuwfdfhds";
        $student->signature_type = $request->signature_type;

        if ($request->signature_type === 'fingerprint' && $request->has('fingerprint_position')) {
            $student->fingerprint_position = $request->fingerprint_position;
        }

        $student->save();

        return redirect()->route('signatures.success', $student->id)
            ->with('success', 'تم إرسال التوقيع بنجاح');
    }

    /**
     * Show success page
     */
    public function success(Student $student)
    {
        return view('signatures.success', compact('student'));
    }

    /**
     * Show the advanced student search form
     */
    public function showSearchForm()
    {
        return view('signatures.search');
    }

    /**
     * Search for students by multiple criteria
     */
    public function searchStudents(Request $request)
    {
        $query = Student::query();

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%')
                ->orWhere('name_en', 'like', '%' . $request->name . '%');
        }

        if ($request->filled('mobile')) {
            $query->orWhere('mobile', 'like', '%' . $request->mobile . '%');
        }

        if ($request->filled('id_number')) {
            $query->orWhere('id_number', 'like', '%' . $request->id_number . '%');
        }

        $students = $query->get();

        if ($students->isEmpty()) {
            return back()->with('error', 'لم يتم العثور على أي طالب بهذه المعلومات')->withInput();
        }

        return view('signatures.search-results', compact('students'));
    }
}
