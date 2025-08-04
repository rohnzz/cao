<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Final List - {{ $finalList->name }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #2196F3;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #2196F3;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .info-section {
            margin-bottom: 30px;
        }
        .info-section h3 {
            color: #2196F3;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .info-item {
            margin-bottom: 10px;
        }
        .info-item strong {
            color: #555;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-approved {
            background-color: #4CAF50;
            color: white;
        }
        .status-submitted {
            background-color: #FF9800;
            color: white;
        }
        .status-rejected {
            background-color: #F44336;
            color: white;
        }
        .status-draft {
            background-color: #9E9E9E;
            color: white;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #f5f5f5;
            border: 1px solid #ddd;
            padding: 12px 8px;
            text-align: left;
            font-weight: bold;
            color: #333;
        }
        td {
            border: 1px solid #ddd;
            padding: 12px 8px;
            vertical-align: top;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            color: #666;
            font-size: 12px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>FINAL LIST</h1>
        <p><strong>{{ $finalList->name }}</strong></p>
        <p>Generated on: {{ now()->format('F d, Y \a\t g:i A') }}</p>
    </div>

    <div class="info-section">
        <h3>List Information</h3>
        <div class="info-grid">
            <div class="info-item">
                <strong>List Name:</strong> {{ $finalList->name }}
            </div>
            <div class="info-item">
                <strong>List Date:</strong> {{ $finalList->list_date ? $finalList->list_date->format('F d, Y') : $finalList->created_at->format('F d, Y') }}
            </div>
            <div class="info-item">
                <strong>Status:</strong> 
                <span class="status-badge status-{{ $finalList->status }}">
                    {{ ucfirst($finalList->status) }}
                </span>
            </div>
            <div class="info-item">
                <strong>Total Students:</strong> {{ $finalList->items->count() }}
            </div>
        </div>
        
        @if($finalList->description)
        <div class="info-item">
            <strong>Description:</strong><br>
            {{ $finalList->description }}
        </div>
        @endif
    </div>

    <div class="info-section">
        <h3>Submission Details</h3>
        <div class="info-grid">
            <div class="info-item">
                <strong>Submitted By:</strong> {{ $finalList->submittedBy ? $finalList->submittedBy->name : 'N/A' }}
            </div>
            <div class="info-item">
                <strong>Created At:</strong> {{ $finalList->created_at->format('F d, Y g:i A') }}
            </div>
            @if($finalList->submitted_at)
            <div class="info-item">
                <strong>Submitted At:</strong> {{ $finalList->submitted_at->format('F d, Y g:i A') }}
            </div>
            @endif
            @if($finalList->approved_by)
            <div class="info-item">
                <strong>Approved By:</strong> {{ $finalList->approvedBy ? $finalList->approvedBy->name : 'N/A' }}
            </div>
            <div class="info-item">
                <strong>Approved At:</strong> {{ $finalList->approved_at->format('F d, Y g:i A') }}
            </div>
            @endif
            @if($finalList->rejection_reason)
            <div class="info-item" style="grid-column: 1 / -1;">
                <strong>Rejection Reason:</strong> {{ $finalList->rejection_reason }}
            </div>
            @endif
        </div>
    </div>

    <div class="info-section">
        <h3>Qualified Students List</h3>
        @if($finalList->items->count() > 0)
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No.</th>
                    <th style="width: 25%;">Name</th>
                    <th style="width: 25%;">Email</th>
                    <th style="width: 20%;">Year & Course</th>
                    <th style="width: 15%;">Institute</th>
                    <th style="width: 10%;">Gender</th>
                </tr>
            </thead>
            <tbody>
                @foreach($finalList->items as $item)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td>{{ $item->auditionee->name }}</td>
                    <td>{{ $item->auditionee->email }}</td>
                    <td>{{ $item->auditionee->year_level }} - {{ $item->auditionee->course }}</td>
                    <td>{{ $item->auditionee->institute }}</td>
                    <td style="text-align: center;">{{ ucfirst($item->auditionee->gender) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p style="text-align: center; color: #666; font-style: italic;">No students in this list.</p>
        @endif
    </div>

    @if($finalList->items->whereNotNull('notes')->count() > 0)
    <div class="info-section">
        <h3>Student Notes</h3>
        <table>
            <thead>
                <tr>
                    <th style="width: 10%;">No.</th>
                    <th style="width: 30%;">Student Name</th>
                    <th style="width: 60%;">Notes</th>
                </tr>
            </thead>
            <tbody>
                @foreach($finalList->items->whereNotNull('notes') as $item)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td>{{ $item->auditionee->name }}</td>
                    <td>{{ $item->notes }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <div class="footer">
        <p>This document was automatically generated by the CAO Information System</p>
        <p>Final List ID: {{ $finalList->id }} | Generated on: {{ now()->format('Y-m-d H:i:s') }}</p>
    </div>
</body>
</html> 