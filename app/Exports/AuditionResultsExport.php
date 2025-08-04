<?php

namespace App\Exports;

use App\Models\AuditionRegistration;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AuditionResultsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return AuditionRegistration::with(['user', 'evaluations.evaluator'])
            ->whereIn('status', ['approved', 'locked'])
            ->orderBy('overall_score', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Rank',
            'Student Name',
            'Email',
            'Program',
            'Year Level',
            'Gender',
            'Technical Score',
            'Performance Score',
            'Attitude Score',
            'Overall Score',
            'Status',
            'Final Notes',
            'Approved By',
            'Approved Date',
            'Locked By',
            'Locked Date'
        ];
    }

    public function map($registration): array
    {
        $evaluation = $registration->evaluations->first();
        
        return [
            $registration->id, // Rank (using ID for now)
            $registration->user->name ?? 'N/A',
            $registration->user->email ?? 'N/A',
            $registration->program,
            $registration->year_level,
            $registration->gender,
            $evaluation ? $evaluation->technical_score : 'N/A',
            $evaluation ? $evaluation->performance_score : 'N/A',
            $evaluation ? $evaluation->attitude_score : 'N/A',
            $registration->overall_score ?? 'N/A',
            ucfirst($registration->status),
            $registration->final_notes ?? 'N/A',
            $registration->approvedBy->name ?? 'N/A',
            $registration->approved_at ? $registration->approved_at->format('Y-m-d H:i:s') : 'N/A',
            $registration->lockedBy->name ?? 'N/A',
            $registration->locked_at ? $registration->locked_at->format('Y-m-d H:i:s') : 'N/A'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'E3F2FD']
                ]
            ]
        ];
    }
} 