<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Employee Report</title>
    <style>
        @page {
            margin: 12mm;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 9px;
            color: #1a1a1a;
        }

        h1 {
            font-size: 16px;
            margin: 0 0 4px 0;
        }

        .subtitle {
            font-size: 10px;
            color: #555;
            margin-bottom: 8px;
        }

        .filters {
            font-size: 9px;
            color: #333;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            padding: 6px;
            background: #fafafa;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 3px 5px;
            vertical-align: top;
        }

        th {
            background: #4338ca;
            color: #fff;
            font-size: 8.5px;
            text-align: left;
        }

        tr:nth-child(even) td {
            background: #f7f7fb;
        }

        .num {
            text-align: right;
        }

        .footer {
            margin-top: 10px;
            font-size: 8px;
            color: #777;
            text-align: right;
        }
    </style>
</head>

<body>
    <h1>Employee Report</h1>
    <div class="subtitle">
        Total: {{ $employees->count() }} employee(s) —
        Generated {{ now()->format('d M Y H:i') }}
    </div>

    <div class="filters">
        <strong>Filters:</strong>
        Status: {{ $filters['status'] }} |
        Department: {{ $filters['department'] }} |
        Office: {{ $filters['office'] }} |
        Position: {{ $filters['position'] }} |
        Hire Date:
        {{ $filters['date_from'] ?? '—' }} → {{ $filters['date_to'] ?? '—' }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 12%;">Employee ID</th>
                <th style="width: 22%;">Full Name</th>
                <th style="width: 8%;">Gender</th>
                <th style="width: 14%;">Department</th>
                <th style="width: 16%;">Position</th>
                <th style="width: 12%;">Status</th>
                <th style="width: 10%;">Hire Date</th>
                <th style="width: 6%;">Age</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($employees as $e)
                <tr>
                    <td>{{ $e->employee_id }}</td>
                    <td>{{ $e->full_name }}</td>
                    <td>{{ ucfirst($e->gender ?? '—') }}</td>
                    <td>{{ $e->department?->name ?? '—' }}</td>
                    <td>{{ $e->position?->name ?? ($e->job_title ?? '—') }}</td>
                    <td>{{ $e->employmentStatus?->name ?? '—' }}</td>
                    <td>{{ $e->hire_date?->format('d M Y') ?? '—' }}</td>
                    <td>{{ $e->date_of_birth?->age ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center; padding: 12px;">No employees match the selected
                        filters.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Printed: {{ now()->format('d M Y H:i') }} — HRMS
    </div>
</body>

</html>
