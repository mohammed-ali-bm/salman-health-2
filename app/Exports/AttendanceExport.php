<?php

namespace App\Exports;

use App\Models\Attendance;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AttendanceExport implements FromArray, WithHeadings, ShouldAutoSize
{
    private Carbon $startDate;
    private Carbon $endDate;
    /** @var string[] */
    private array $dateColumns;

    public function __construct(string $startDate, string $endDate)
    {
        $this->startDate = Carbon::parse($startDate)->startOfDay();
        $this->endDate = Carbon::parse($endDate)->endOfDay();

        // Build list of date strings (Y-m-d)
        $this->dateColumns = [];
        $cursor = $this->startDate->copy();
        while ($cursor->lte($this->endDate)) {
            $this->dateColumns[] = $cursor->toDateString();
            $cursor->addDay();
        }
    }

    public function headings(): array
    {
        $base = ['الاسم', 'الجوال', 'الرقم الجامعي'];
        $totals = ['إجمالي الحضور', 'إجمالي الغياب', 'إجمالي التأخر', 'نسبة الحضور'];
        // Header shows dates as Y-m-d; keep simple for sortability
        return array_merge($base, $this->dateColumns, $totals);
    }

    public function array(): array
    {
        // Fetch students
        $students = Student::orderBy('name')
            ->get(['id', 'name', 'mobile', 'id_number']);

        if ($students->isEmpty()) {
            return [];
        }

        // Fetch attendance within range and index by [student_id][date]
        $attendances = Attendance::select('student_id', 'date', 'attended', 'is_late')
            ->whereBetween('date', [$this->startDate->toDateString(), $this->endDate->toDateString()])
            ->get();

        $attendanceByStudentDate = [];
        foreach ($attendances as $attendance) {
            $dateKey = Carbon::parse($attendance->date)->toDateString();
            $attendanceByStudentDate[$attendance->student_id][$dateKey] = [
                'attended' => (bool) $attendance->attended,
                'is_late' => (bool) $attendance->is_late,
            ];
        }

        $rows = [];
        $totalDays = max(count($this->dateColumns), 0);

        foreach ($students as $student) {
            $row = [
                $student->name,
                $student->mobile,
                $student->id_number,
            ];

            $presentDays = 0;
            $absentDays = 0;
            $lateDays = 0;

            foreach ($this->dateColumns as $date) {
                $cell = 'غائب';
                $record = $attendanceByStudentDate[$student->id][$date] ?? null;
                if ($record) {
                    if ($record['attended']) {
                        if ($record['is_late']) {
                            $cell = 'متأخر';
                            $lateDays++;
                        } else {
                            $cell = 'حاضر';
                        }
                        $presentDays++;
                    } else {
                        $cell = 'غائب';
                        $absentDays++;
                    }
                } else {
                    // No record => treat as absent
                    $absentDays++;
                }

                $row[] = $cell;
            }

            $attendancePercentage = $totalDays > 0
                ? round(($presentDays / $totalDays) * 100, 1)
                : 0;

            $row[] = $presentDays;
            $row[] = $absentDays;
            $row[] = $lateDays;
            $row[] = $attendancePercentage; // numeric; users can format as percentage in Excel

            $rows[] = $row;
        }

        return $rows;
    }
}
