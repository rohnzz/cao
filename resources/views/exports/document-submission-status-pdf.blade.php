<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Submission Status Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            color: #333;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f5f5f5;
            font-weight: bold;
            text-align: center;
        }
        .status-pending {
            color: #ffc107;
            font-weight: bold;
        }
        .status-complete {
            color: #28a745;
            font-weight: bold;
        }
        .status-incomplete {
            color: #dc3545;
            font-weight: bold;
        }
        .summary {
            margin-top: 30px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        .summary h3 {
            margin-top: 0;
            color: #333;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>CAO IS System</h1>
        <h2>Document Submission Status Report</h2>
        <p>Generated on: {{ date('F d, Y \a\t g:i A') }}</p>
        <p>Total Registrations: {{ $registrations->count() }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Student Name</th>
                <th>Email</th>
                <th>Program</th>
                <th>Year Level</th>
                <th>Gender</th>
                <th>Document Status</th>
                <th>Registration Date</th>
                <th>Audition Date</th>
                <th>Venue</th>
                <th>Status</th>
                <th>Contact Number</th>
            </tr>
        </thead>
        <tbody>
            @foreach($registrations as $index => $registration)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>{{ $registration->user->name ?? 'N/A' }}</td>
                <td>{{ $registration->user->email ?? 'N/A' }}</td>
                <td>{{ $registration->program }}</td>
                <td>{{ $registration->year_level }}</td>
                <td>{{ $registration->gender }}</td>
                <td class="status-{{ $registration->document_status ?? 'pending' }}">
                    {{ ucfirst($registration->document_status ?? 'pending') }}
                </td>
                <td>{{ $registration->created_at->format('M d, Y') }}</td>
                <td>{{ $registration->audition_date ? $registration->audition_date->format('M d, Y') : 'N/A' }}</td>
                <td>{{ $registration->venue ?? 'N/A' }}</td>
                <td>{{ ucfirst($registration->status) }}</td>
                <td>{{ $registration->contact_number ?? 'N/A' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <h3>Submission Statistics</h3>
        <table style="width: 50%; margin: 0;">
            <tr>
                <td><strong>Total Registrations:</strong></td>
                <td>{{ $registrations->count() }}</td>
            </tr>
            <tr>
                <td><strong>Complete Documents:</strong></td>
                <td>{{ $registrations->where('document_status', 'complete')->count() }}</td>
            </tr>
            <tr>
                <td><strong>Incomplete Documents:</strong></td>
                <td>{{ $registrations->where('document_status', 'incomplete')->count() }}</td>
            </tr>
            <tr>
                <td><strong>Pending Documents:</strong></td>
                <td>{{ $registrations->where('document_status', 'pending')->count() }}</td>
            </tr>
            <tr>
                <td><strong>No Document Status:</strong></td>
                <td>{{ $registrations->whereNull('document_status')->count() }}</td>
            </tr>
        </table>
    </div>

    <div class="summary">
        <h3>Program Distribution</h3>
        <table style="width: 50%; margin: 0;">
            @foreach($registrations->groupBy('program') as $program => $programRegistrations)
            <tr>
                <td><strong>{{ $program }}:</strong></td>
                <td>{{ $programRegistrations->count() }} students</td>
            </tr>
            @endforeach
        </table>
    </div>

    <div class="summary">
        <h3>Status Distribution</h3>
        <table style="width: 50%; margin: 0;">
            @foreach($registrations->groupBy('status') as $status => $statusRegistrations)
            <tr>
                <td><strong>{{ ucfirst($status) }}:</strong></td>
                <td>{{ $statusRegistrations->count() }} students</td>
            </tr>
            @endforeach
        </table>
    </div>

    <div class="footer">
        <p>This report was generated automatically by the CAO IS System.</p>
        <p>For any questions or concerns, please contact the system administrator.</p>
    </div>
</body>
</html> 