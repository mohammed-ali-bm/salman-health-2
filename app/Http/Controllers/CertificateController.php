<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    /**
     * Show the certificate search form
     */
    public function index()
    {
        return view('certificates.index');
    }

    /**
     * Search for certificates by ID number
     */
    public function search(Request $request)
    {
        $request->validate([
            'id_number' => 'required|digits:10'
        ], [
            'id_number.required' => 'رقم الهوية مطلوب',
            'id_number.digits' => 'رقم الهوية يجب أن يكون 10 أرقام'
        ]);

        $idNumber = $request->id_number;

        // Get all files from the certificates directory
        $allFiles = Storage::disk('public')->files('certificates');

        // Filter files that start with the ID number
        $certificates = collect($allFiles)
            ->filter(function ($file) use ($idNumber) {
                $filename = basename($file);
                return str_starts_with($filename, $idNumber);
            })
            ->map(function ($file) use ($idNumber) {
                $filename = basename($file);
                
                // Remove the ID number and the character after it (Arabic tatweel ـ or underscore _)
                // First, remove the ID number
                $displayName = $filename;
                if (str_starts_with($displayName, $idNumber)) {
                    $displayName = substr($displayName, strlen($idNumber));
                    // Remove leading Arabic tatweel (ـ), underscore (_), or space
                    $displayName = ltrim($displayName, "ـ_ \t\n\r\0\x0B");
                }
                
                return [
                    'full_path' => $file,
                    'original_name' => $filename,
                    'display_name' => $displayName,
                    'url' => Storage::url($file)
                ];
            })
            ->values();

        return view('certificates.index', [
            'certificates' => $certificates,
            'id_number' => $idNumber
        ]);
    }

    /**
     * Download a certificate file
     */
    public function download($filename)
    {
        $filePath = 'certificates/' . $filename;

        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'الملف غير موجود');
        }

        $fullPath = Storage::disk('public')->path($filePath);

        // Force download with aggressive headers for Safari
        return response()->download($fullPath, $filename, [
            'Content-Type' => 'application/octet-stream',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Transfer-Encoding' => 'binary',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Pragma' => 'public',
            'Expires' => '0'
        ]);
    }
}

