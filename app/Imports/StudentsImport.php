<?php

namespace App\Imports;

use App\Models\Student;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\Importable;

class StudentsImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    use Importable;

    /**
     * @var array
     */
    protected array $results = [
        'imported' => 0,
        'skipped' => 0,
        'updated' => 0,
        'errors' => [],
        'debug' => [],
    ];

    /**
     * @var bool
     */
    protected bool $updateExisting;

    /**
     * @var array Stores the detected headers for debugging
     */
    protected array $detectedHeaders = [];

    /**
     * Auto-generated card_id sequence state.
     */
    protected bool $cardSequenceInitialized = false;
    protected string $cardIdPrefix = '';
    protected string $cardIdSuffix = '';
    protected int $cardIdPadding = 0;
    protected int $nextCardIdNumber = 1;

    /**
     * Constructor
     * 
     * @param bool $updateExisting Whether to update existing students or skip them
     */
    public function __construct(bool $updateExisting = false)
    {
        $this->updateExisting = $updateExisting;
    }

    /**
     * @param Collection $rows
     */
    public function collection(Collection $rows)
    {
        $rowNumber = 1; // Start from 1 since we skip header row

        // Debug: Log total rows
        Log::info('StudentsImport: Total rows received: ' . $rows->count());

        if ($rows->isEmpty()) {
            $this->results['errors'][] = [
                'row' => 0,
                'data' => [],
                'messages' => ['الملف فارغ أو لا يحتوي على بيانات'],
            ];
            return;
        }

        // Capture headers from first row for debugging
        $firstRow = $rows->first();
        if ($firstRow) {
            $this->detectedHeaders = array_keys($firstRow->toArray());
            $this->results['debug']['detected_headers'] = $this->detectedHeaders;
            Log::info('StudentsImport: Detected headers: ' . json_encode($this->detectedHeaders, JSON_UNESCAPED_UNICODE));
        }

        foreach ($rows as $row) {
            $rowNumber++;

            $rowArray = $row->toArray();

            // Debug log the raw row data  
            Log::debug('StudentsImport: Processing row ' . $rowNumber . ': ' . json_encode($rowArray, JSON_UNESCAPED_UNICODE));

            // Map headers - support both Arabic and English headers
            $data = $this->mapRowToData($rowArray);

            // Debug: Show mapped data
            Log::debug('StudentsImport: Mapped data for row ' . $rowNumber . ': ' . json_encode($data, JSON_UNESCAPED_UNICODE));

            // Skip if both required fields are empty (completely empty row)
            if (empty($data['name']) && empty($data['id_number'])) {
                $this->results['errors'][] = [
                    'row' => $rowNumber,
                    'data' => $data,
                    'messages' => ['لم يتم العثور على الاسم أو رقم الهوية - تحقق من أسماء الأعمدة'],
                    'raw_headers' => array_keys($rowArray),
                ];
                $this->results['skipped']++;
                continue;
            }

            // Convert all values to strings (Excel returns numbers as integers/floats)
            $data['name'] = $data['name'] !== null ? trim((string) $data['name']) : null;
            $data['name_en'] = $data['name_en'] !== null ? trim((string) $data['name_en']) : null;
            $data['id_number'] = $data['id_number'] !== null ? trim((string) $data['id_number']) : null;
            $data['mobile'] = $data['mobile'] !== null ? trim((string) $data['mobile']) : null;
            $data['card_id'] = $data['card_id'] !== null ? trim((string) $data['card_id']) : null;

            // Validate the row data
            $validator = Validator::make($data, [
                'name' => 'required|string|max:255',
                'name_en' => 'nullable|string|max:255',
                'id_number' => 'required|string|max:20',
                'mobile' => 'nullable|string|max:15',
                'card_id' => 'nullable|string|max:255',
            ], [
                'name.required' => 'اسم الطالب مطلوب',
                'name.max' => 'اسم الطالب يجب أن لا يتجاوز 255 حرف',
                'id_number.required' => 'رقم الهوية مطلوب',
                'id_number.max' => 'رقم الهوية يجب أن لا يتجاوز 20 حرف',
            ]);

            if ($validator->fails()) {
                $this->results['errors'][] = [
                    'row' => $rowNumber,
                    'data' => $data,
                    'messages' => $validator->errors()->all(),
                ];
                $this->results['skipped']++;
                continue;
            }

            try {
                // Check if student already exists by id_number or mobile
                $existingStudent = Student::query()
                    ->where('id_number', $data['id_number'])
                    ->when(!empty($data['mobile']), function ($query) use ($data) {
                        $query->orWhere('mobile', $data['mobile']);
                    })
                    ->first();

                if ($existingStudent) {
                    if ($this->updateExisting) {
                        // Update existing student (except token)
                        $existingStudent->update([
                            'name' => $data['name'],
                            'name_en' => $data['name_en'] ?? $existingStudent->name_en,
                            'mobile' => $data['mobile'] ?? $existingStudent->mobile,
                            'card_id' => $data['card_id'] ?? $existingStudent->card_id,
                        ]);
                        $this->results['updated']++;
                        Log::info('StudentsImport: Updated student ID ' . $existingStudent->id);
                    } else {
                        $this->results['errors'][] = [
                            'row' => $rowNumber,
                            'data' => $data,
                            'messages' => ['الطالب موجود مسبقاً (رقم الهوية أو الجوال مستخدم بالفعل)'],
                        ];
                        $this->results['skipped']++;
                    }
                } else {
                    if (empty($data['card_id'])) {
                        $data['card_id'] = $this->generateNextCardId();
                    }

                    // Generate unique token for new student
                    $data['token'] = $this->generateUniqueToken();

                    // Create new student
                    $student = Student::create($data);
                    $this->results['imported']++;
                    Log::info('StudentsImport: Created new student ID ' . $student->id);
                }
            } catch (\Exception $e) {
                Log::error('StudentsImport: Error on row ' . $rowNumber . ': ' . $e->getMessage());
                $this->results['errors'][] = [
                    'row' => $rowNumber,
                    'data' => $data,
                    'messages' => ['خطأ في الإضافة: ' . $e->getMessage()],
                ];
                $this->results['skipped']++;
            }
        }

        Log::info('StudentsImport: Completed. Imported: ' . $this->results['imported'] . ', Updated: ' . $this->results['updated'] . ', Skipped: ' . $this->results['skipped']);
    }

    /**
     * Map the row to our expected data format
     * Supports Arabic headers, English headers, and slugified versions
     * The Excel package converts Arabic headers to slugs like: الاسم -> alasm
     */
    protected function mapRowToData(array $rowArray): array
    {
        return [
            'name' => $this->findValue($rowArray, [
                // Slugified Arabic (what Excel package produces)
                'alasm',
                // Original Arabic
                'الاسم',
                'اسم_الطالب',
                'اسم الطالب',
                'اسم',
                // English
                'name',
                'student_name',
            ]),

            'name_en' => $this->findValue($rowArray, [
                // Slugified Arabic
                'alasm_balanglyzy',
                'alasm_balanjlyzy',
                'alasm_alanglyz',
                // Original Arabic
                'الاسم_بالانجليزية',
                'الاسم بالإنجليزية',
                'الاسم_الانجليزي',
                'الاسم بالانجليزية',
                'اسم_بالانجليزية',
                // English
                'name_en',
                'english_name',
                'nameen',
            ]),

            'id_number' => $this->findValue($rowArray, [
                // Slugified Arabic
                'rkm_alhoy',
                'rkm_alhwyh',
                'rqm_alhwyh',
                // Original Arabic
                'رقم_الهوية',
                'رقم الهوية',
                'الهوية',
                'رقمالهوية',
                // English
                'id_number',
                'national_id',
                'idnumber',
            ]),

            'mobile' => $this->findValue($rowArray, [
                // Slugified Arabic
                'rkm_algoal',
                'rkm_aljwal',
                'rqm_aljwal',
                'algoal',
                'aljwal',
                // Original Arabic
                'الجوال',
                'رقم_الجوال',
                'رقم الجوال',
                'رقمالجوال',
                'الموبايل',
                'الهاتف',
                // English
                'mobile',
                'phone',
            ]),

            'card_id' => $this->findValue($rowArray, [
                // Slugified Arabic
                'rkm_albtak',
                'rkm_albtaqh',
                'rqm_albtaqh',
                // Original Arabic
                'رقم_البطاقة',
                'رقم البطاقة',
                'البطاقة',
                'رقمالبطاقة',
                // English
                'card_id',
                'card_number',
                'cardid',
            ]),
        ];
    }

    /**
     * Find a value in the row array by trying multiple possible keys
     */
    protected function findValue(array $rowArray, array $possibleKeys)
    {
        foreach ($possibleKeys as $key) {
            // Try exact match (case-sensitive)
            if (array_key_exists($key, $rowArray) && $rowArray[$key] !== null && $rowArray[$key] !== '') {
                return $rowArray[$key];
            }

            // Try lowercase match
            $lowerKey = strtolower($key);
            foreach ($rowArray as $rowKey => $value) {
                if (strtolower($rowKey) === $lowerKey && $value !== null && $value !== '') {
                    return $value;
                }
            }
        }

        return null;
    }

    /**
     * Generate a unique token for the student
     */
    protected function generateUniqueToken(): string
    {
        do {
            $token = bin2hex(random_bytes(16));
        } while (Student::where('token', $token)->exists());

        return $token;
    }

    /**
     * Generate the next card_id using latest numeric sequence from DB.
     */
    protected function generateNextCardId(): string
    {
        if (!$this->cardSequenceInitialized) {
            $lastCardId = Student::query()
                ->whereNotNull('card_id')
                ->where('card_id', '!=', '')
                ->latest('id')
                ->value('card_id');

            if (is_string($lastCardId) && preg_match('/^(.*?)(\d+)([^0-9]*)$/', $lastCardId, $matches)) {
                $this->cardIdPrefix = $matches[1];
                $this->cardIdSuffix = $matches[3];
                $this->cardIdPadding = strlen($matches[2]);
                $this->nextCardIdNumber = ((int) $matches[2]) + 1;
            } else {
                $this->cardIdPrefix = '';
                $this->cardIdSuffix = '';
                $this->cardIdPadding = 0;
                $this->nextCardIdNumber = 1;
            }

            $this->cardSequenceInitialized = true;
        }

        $numberPart = $this->cardIdPadding > 0
            ? str_pad((string) $this->nextCardIdNumber, $this->cardIdPadding, '0', STR_PAD_LEFT)
            : (string) $this->nextCardIdNumber;

        $generatedCardId = $this->cardIdPrefix . $numberPart . $this->cardIdSuffix;
        $this->nextCardIdNumber++;

        return $generatedCardId;
    }

    /**
     * Get import results
     */
    public function getResults(): array
    {
        return $this->results;
    }

    /**
     * Get detected headers
     */
    public function getDetectedHeaders(): array
    {
        return $this->detectedHeaders;
    }

    /**
     * Get the total processed count
     */
    public function getTotalProcessed(): int
    {
        return $this->results['imported'] + $this->results['updated'] + $this->results['skipped'];
    }
}
