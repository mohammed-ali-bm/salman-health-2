<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class StudentCardController extends Controller
{
    /**
     * Generate QR code cards for students
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function generate(Request $request)
    {

        // exit('done');
        // Testing mode flag
        $testMode = $request->has('test');
        $debug = $request->has('debug');

        // If in test mode, only process one student
        $students = $testMode ? Student::take(1)->get() : Student::all();

        // Check if card template exists
        if (!Storage::disk('local')->exists('card.png')) {
            return response()->json(['error' => 'Card template not found'], 404);
        }

        // Get font path - use Arial if available, otherwise use a system font
        $fontPath = $this->getFontPath();
        if (!$fontPath) {
            return response()->json(['error' => 'No suitable font found for text rendering'], 500);
        }

        // Initialize the image manager with GD driver
        $manager = new ImageManager(new Driver());

        // Debug information
        if ($debug) {
            $info = [
                'php_version' => PHP_VERSION,
                'gd_info' => function_exists('gd_info') ? gd_info() : 'GD not available',
                'driver' => 'GD',
                'font_path' => $fontPath,
                'card_template' => storage_path('app/card.png'),
                'storage_public_path' => storage_path('app/public'),
                'students_count' => $students->count()
            ];
            return response()->json(['debug_info' => $info]);
        }

        // Count of processed cards
        $processedCount = 0;

        foreach ($students as $student) {


            if ($student->card_src) {
                continue;
            }

            try {
                // Generate QR code for the student
                $qrCode = QrCode::format('png')
                    ->size(880) // QR code size as requested
                    ->generate(route('student.attendance', ['token' => $student->token]));

                // Save QR code temporarily
                $qrPath = storage_path('app/temp_qr_' . $student->id . '.png');
                file_put_contents($qrPath, $qrCode);

                // Load the card template
                $cardTemplate = $manager->read(storage_path('app/card.png'));

                // Add student name_en in uppercase at position specified (centered, 220px from top, white color)
                $cardTemplate->text(
                    strtoupper($student->name_en),
                    $cardTemplate->width() / 2, // Centered horizontally
                    220,
                    function ($font) use ($fontPath) {
                        $font->file($fontPath);
                        $font->size(55);
                        $font->color('#ffffff');
                        $font->align('center');
                        $font->valign('top');
                    }
                );

                // Add card_id at position specified (centered, 380px from top, white color)
                $cardTemplate->text(
                    $student->card_id,
                    $cardTemplate->width() / 2, // Centered horizontally
                    380,
                    function ($font) use ($fontPath) {
                        $font->file($fontPath);
                        $font->size(70);
                        $font->color('#ffffff');
                        $font->align('center');
                        $font->valign('top');
                    }
                );

                // Add QR code to the card at specified position (240px from left, 1200px from top)
                $qrImage = $manager->read($qrPath);
                $cardTemplate->place($qrImage, 'top-left', 240, 1200);

                // Generate a filename for the card
                $cardFilename = 'student_card_' . $student->id . '.png';
                $cardPath = storage_path('app/public/' . $cardFilename);

                // Make sure the directory exists
                if (!file_exists(storage_path('app/public'))) {
                    mkdir(storage_path('app/public'), 0755, true);
                }

                // Save the card image
                $cardTemplate->save($cardPath);

                // Update the student with the card source path
                $student->card_src = 'storage/' . $cardFilename;
                $student->save();

                // Clean up temporary QR file
                if (file_exists($qrPath)) {
                    unlink($qrPath);
                }

                $processedCount++;

                // If in test mode, return the first card
                if ($testMode) {
                    return response()->file($cardPath);
                }
            } catch (\Exception $e) {
                // Log the error and continue with next student
                if (file_exists($qrPath ?? '')) {
                    unlink($qrPath);
                }

                if ($testMode) {
                    return response()->json(['error' => 'Failed to generate card: ' . $e->getMessage(),           'font_path' => $fontPath,], 500);
                }

                // Log error
                Log::error('Failed to generate card for student ID ' . $student->id . ': ' . $e->getMessage());
                continue;
            }
        }

        return response()->json([
            'success' => true,

            'message' => $processedCount . ' student cards generated successfully'
        ]);
    }

    /**
     * Get available font path
     * 
     * @return string|null
     */
    private function getFontPath()
    {
        // First check if our downloaded OpenSans font exists
        if (file_exists(public_path('fonts/OpenSans-Bold.ttf'))) {
            return public_path('fonts/OpenSans-Bold.ttf');
        }

        // Check if Arial exists in our custom fonts directory
        if (file_exists(public_path('fonts/arial.ttf'))) {
            return public_path('fonts/arial.ttf');
        }

        // Common system font paths
        $possibleFonts = [
            // macOS
            '/System/Library/Fonts/Helvetica.ttc',
            '/Library/Fonts/Arial.ttf',
            // Linux
            '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',
            '/usr/share/fonts/truetype/liberation/LiberationSans-Regular.ttf',
            // Windows
            'C:\\Windows\\Fonts\\arial.ttf',
        ];

        foreach ($possibleFonts as $font) {
            if (file_exists($font)) {
                return $font;
            }
        }

        return null;
    }

    /**
     * Show the public card check form
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function showCardCheckForm(Request $request)
    {
        return view('card-check');
    }

    /**
     * Check card status by mobile number
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function checkCardByMobile(Request $request)
    {
        $request->validate([
            'mobile' => 'required|string|min:9|max:13'
        ]);

        $mobile = $request->input('mobile');

        // Clean the mobile number (remove spaces, dashes, etc.)
        $cleanMobile = preg_replace('/[^0-9]/', '', $mobile);

        // Try to find student with different mobile number formats
        $student = null;

        // First, try exact match
        $student = Student::where('mobile', $mobile)->first();

        // If not found, try cleaned version
        if (!$student) {
            $student = Student::where('mobile', $cleanMobile)->first();
        }

        // If not found and starts with 05, try with just 5
        if (!$student && str_starts_with($cleanMobile, '05')) {
            $alternativeMobile = substr($cleanMobile, 1); // Remove first '0'
            $student = Student::where('mobile', $alternativeMobile)->first();
        }

        // If not found and starts with 5, try with 05
        if (!$student && str_starts_with($cleanMobile, '5') && !str_starts_with($cleanMobile, '05')) {
            $alternativeMobile = '0' . $cleanMobile; // Add '0' at the beginning
            $student = Student::where('mobile', $alternativeMobile)->first();
        }

        // If still not found, try more variations
        if (!$student) {
            // Try searching with LIKE for partial matches
            $variations = [
                $cleanMobile,
                ltrim($cleanMobile, '0'), // Remove leading zeros
                '0' . ltrim($cleanMobile, '0'), // Add one leading zero
                '+966' . ltrim($cleanMobile, '0'), // Try with country code
            ];

            foreach ($variations as $variation) {
                $student = Student::where('mobile', 'LIKE', '%' . $variation . '%')->first();
                if ($student) break;
            }
        }

        return view('card-check', [
            'mobile' => $mobile,
            'student' => $student,
            'searched' => true
        ]);
    }

    /**
     * View a student's card
     *
     * @param Student $student
     * @return \Illuminate\Http\Response
     */
    public function view(Student $student)
    {
        if (!$student->card_src) {
            return response()->json(['error' => 'Card not generated for this student'], 404);
        }

        $cardPath = str_replace('storage/', 'app/public/', $student->card_src);
        return response()->file(storage_path($cardPath));
    }

    /**
     * Download a student's card
     *
     * @param Student $student
     * @return \Illuminate\Http\Response
     */
    public function download(Student $student)
    {
        if (!$student->card_src) {
            return response()->json(['error' => 'Card not generated for this student'], 404);
        }

        $cardPath = str_replace('storage/', 'app/public/', $student->card_src);
        $fileName = 'student_card_' . $student->name_en . '.png';

        return response()->download(storage_path($cardPath), $fileName);
    }
}
