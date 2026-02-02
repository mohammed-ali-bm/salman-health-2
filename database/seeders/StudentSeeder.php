<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = storage_path('app/students.json');

        if (!File::exists($jsonPath)) {
            $this->command->error('Students JSON file not found!');
            return;
        }

        $students = json_decode(File::get($jsonPath), true);
        $i = 0;
        foreach ($students as $student) {
            // Check if student already exists by card_id
            $cardId = "AJ-" . str_pad($i, 4, '0', STR_PAD_LEFT);
            $existingStudent = Student::where('id_number', $student[3])->first();

            if ($existingStudent) {
                // Update existing student
                $existingStudent->update([
                    // 'name' => $student[0] ?? '',
                    // 'name_en' => $student[2] ?? '',
                    // 'id_number' => $student[3] ?? null,
                    'mobile' => $student[4] ?? null,
                    // 'token' => Str::random(50),
                ]);
            } else {
                // Create new student
                // Student::create([
                //     'name' => $student[0] ?? '',
                //     'name_en' => $student[2] ?? '',
                //     'id_number' => $student[3] ?? null,
                //     'mobile' => $student[2] ?? null,
                //     'token' => Str::random(50),
                //     'card_id' => $cardId,
                //     'card_src' => null,
                // ]);
            }
            $i++;
        }

        $this->command->info('Students seeded successfully!');
    }
}
