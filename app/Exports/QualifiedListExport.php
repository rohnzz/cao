<?php

namespace App\Exports;

use App\Models\QualifiedList;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class QualifiedListExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $qualifiedList;

    public function __construct(QualifiedList $qualifiedList)
    {
        $this->qualifiedList = $qualifiedList;
    }

    public function collection()
    {
        return $this->qualifiedList->items;
    }

    public function headings(): array
    {
        return [
            'No.',
            'Name',
            'Email',
            'Program',
            'Year Level',
            'Gender',
            'Overall Score',
            'Notes'
        ];
    }

    public function map($item): array
    {
        $evaluation = $item->auditionRegistration->evaluations->first();
        $score = $evaluation ? $evaluation->overall_score : 'N/A';

        return [
            $item->id,
            $item->auditionRegistration->user->name,
            $item->auditionRegistration->user->email,
            $item->auditionRegistration->program,
            $item->auditionRegistration->year_level,
            ucfirst($item->auditionRegistration->gender),
            $score,
            $item->notes ?: ''
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header styling
        $sheet->getStyle('A1:H1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '42A5F5'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ]);

        // Auto-size columns
        foreach (range('A', 'H') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        // Add borders to all cells
        $sheet->getStyle('A1:H' . ($sheet->getHighestRow()))->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        return $sheet;
    }

    public function title(): string
    {
        return 'Qualified Students';
    }
} 