<?php

namespace App\Exports;

use App\Models\AuditionRegistration;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DocumentSubmissionStatusExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return AuditionRegistration::with(['user'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Student Name',
            'Email',
            'Program',
            'Year Level',
            'Gender',
            'Document Status',
            'Registration Date',
            'Audition Date',
            'Venue',
            'Status',
            'Contact Number',
            'Emergency Contact'
        ];
    }

    public function map($registration): array
    {
        return [
            $registration->user->name ?? 'N/A',
            $registration->user->email ?? 'N/A',
            $registration->program,
            $registration->year_level,
            $registration->gender,
            ucfirst($registration->document_status ?? 'pending'),
            $registration->created_at->format('Y-m-d H:i:s'),
            $registration->audition_date ? $registration->audition_date->format('Y-m-d') : 'N/A',
            $registration->venue ?? 'N/A',
            ucfirst($registration->status),
            $registration->contact_number ?? 'N/A',
            $registration->emergency_contact ?? 'N/A'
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