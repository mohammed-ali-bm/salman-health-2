<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class StudentsImportTemplate implements FromArray, WithHeadings, ShouldAutoSize, WithStyles, WithTitle
{
    /**
     * Template headers (Arabic)
     */
    public function headings(): array
    {
        return [
            'الاسم',
            'الاسم بالإنجليزية',
            'رقم الهوية',
            'رقم الجوال',
            'رقم البطاقة',
        ];
    }

    /**
     * Sample data rows
     */
    public function array(): array
    {
        return [
            ['محمد أحمد الشهري', 'Mohammed Ahmed Alshehri', '1234567890', '0501234567', 'CARD001'],
            ['أحمد علي السالم', 'Ahmed Ali Alsalem', '1234567891', '0551234567', 'CARD002'],
            ['خالد محمد العتيبي', 'Khaled Mohammed Alotaibi', '1234567892', '0561234567', 'CARD003'],
        ];
    }

    /**
     * Sheet title
     */
    public function title(): string
    {
        return 'بيانات الطلاب';
    }

    /**
     * Apply styles to the worksheet
     */
    public function styles(Worksheet $sheet): array
    {
        // Header row styling
        $headerStyle = [
            'font' => [
                'bold' => true,
                'size' => 12,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2563eb'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ];

        // Data rows styling
        $dataStyle = [
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_RIGHT,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'E2E8F0'],
                ],
            ],
        ];

        // Set row height for header
        $sheet->getRowDimension(1)->setRowHeight(30);

        // Set row height for data rows
        for ($i = 2; $i <= 4; $i++) {
            $sheet->getRowDimension($i)->setRowHeight(25);
        }

        // Set sheet direction to RTL for Arabic support
        $sheet->setRightToLeft(true);

        return [
            1 => $headerStyle,
            'A2:E4' => $dataStyle,
        ];
    }
}
