<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audition Final Results</title>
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
        .score {
            text-align: center;
            font-weight: bold;
        }
        .status-approved {
            color: #28a745;
            font-weight: bold;
        }
        .status-locked {
            color: #ffc107;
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
        <h2>Audition Final Results Report</h2>
        <p>Generated on: {{ date('F d, Y \a\t g:i A') }}</p>
        <p>Total Approved Candidates: {{ $registrations->count() }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Rank</th>
                <th>Student Name</th>
                <th>Email</th>
                <th>Program</th>
                <th>Year Level</th>
                <th>Technical Score</th>
                <th>Performance Score</th>
                <th>Attitude Score</th>
                <th>Overall Score</th>
                <th>Status</th>
                <th>Final Notes</th>
            </tr>
        </thead>
        <tbody>
            @foreach($registrations as $index => $registration)
            @php
                $evaluation = $registration->evaluations->first();
            @endphp
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>{{ $registration->user->name ?? 'N/A' }}</td>
                <td>{{ $registration->user->email ?? 'N/A' }}</td>
                <td>{{ $registration->program }}</td>
                <td>{{ $registration->year_level }}</td>
                <td class="score">{{ $evaluation ? $evaluation->technical_score : 'N/A' }}/10</td>
                <td class="score">{{ $evaluation ? $evaluation->performance_score : 'N/A' }}/10</td>
                <td class="score">{{ $evaluation ? $evaluation->attitude_score : 'N/A' }}/10</td>
                <td class="score">{{ $registration->average_score ?? 'N/A' }}/10</td>
                <td class="status-{{ $registration->status }}">
                    {{ ucfirst($registration->status) }}
                </td>
                <td>{{ Str::limit($registration->final_notes ?? 'No notes', 50) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <h3>Summary Statistics</h3>
        <table style="width: 50%; margin: 0;">
            <tr>
                <td><strong>Total Approved:</strong></td>
                <td>{{ $registrations->where('status', 'approved')->count() }}</td>
            </tr>
            <tr>
                <td><strong>Total Locked:</strong></td>
                <td>{{ $registrations->where('status', 'locked')->count() }}</td>
            </tr>
            <tr>
                <td><strong>Average Overall Score:</strong></td>
                <td>{{ number_format($registrations->avg('average_score'), 2) }}/10</td>
            </tr>
            <tr>
                <td><strong>Highest Score:</strong></td>
                <td>{{ number_format($registrations->max('average_score'), 2) }}/10</td>
            </tr>
            <tr>
                <td><strong>Lowest Score:</strong></td>
                <td>{{ number_format($registrations->min('average_score'), 2) }}/10</td>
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

    <div class="footer">
        <p>This report was generated automatically by the CAO IS System.</p>
        <p>For any questions or concerns, please contact the system administrator.</p>
    </div>
</body>
</html> 