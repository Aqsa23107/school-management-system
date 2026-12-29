<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }} — Greenwood School SMS</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; color: #212529; font-size: 11px; margin: 16px; }
        .header { border-bottom: 2px solid #198754; padding-bottom: 10px; margin-bottom: 14px; }
        .header h2 { margin: 0; color: #198754; font-size: 18px; }
        .header p { margin: 2px 0 0; color: #555; font-size: 11px; }
        .summary { margin-bottom: 14px; }
        .summary span { display: inline-block; background: #e8f5e9; border: 1px solid #198754; color: #146c43; padding: 4px 10px; margin-right: 8px; border-radius: 4px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #198754; color: #fff; padding: 6px 8px; text-align: left; font-size: 10px; }
        td { border: 1px solid #d7e2dc; padding: 6px 8px; }
        tr:nth-child(even) td { background: #f5f7f6; }
        .no-print { margin-bottom: 12px; text-align: right; }
        .btn { display: inline-block; padding: 6px 14px; background: #198754; color: #fff; text-decoration: none; border-radius: 5px; border: none; cursor: pointer; font-size: 12px; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>
    @if(empty($isPdf))
        <div class="no-print">
            <button onclick="window.print()" class="btn">Print Report</button>
        </div>
    @endif

    <div class="header">
        <h2>Greenwood International School — {{ $title }}</h2>
        <p>Generated on {{ date('d M Y, h:i A') }}</p>
    </div>

    <div class="summary">
        @foreach($summary as $label => $value)
            <span>{{ $label }}: {{ $value }}</span>
        @endforeach
    </div>

    @if(in_array($type, ['students', 'active_students', 'passed_out']))
        <table>
            <thead>
                <tr><th>Admission #</th><th>Student</th><th>Father Name</th><th>Class</th><th>Gender</th><th>Admission Date</th><th>Status</th></tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                    <tr>
                        <td>{{ $row->admission_number }}</td>
                        <td>{{ $row->student_name }}</td>
                        <td>{{ $row->father_name }}</td>
                        <td>{{ $row->schoolClass?->display_name ?? '—' }}</td>
                        <td>{{ $row->gender }}</td>
                        <td>{{ $row->admission_date->format('d M Y') }}</td>
                        <td>{{ $row->status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @elseif($type === 'teachers')
        <table>
            <thead>
                <tr><th>Teacher ID</th><th>Name</th><th>Qualification</th><th>Specialization</th><th>Classes</th><th>Salary</th><th>Status</th></tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                    <tr>
                        <td>{{ $row->teacher_id }}</td>
                        <td>{{ $row->full_name }}</td>
                        <td>{{ $row->qualification }}</td>
                        <td>{{ $row->specialization }}</td>
                        <td>{{ $row->classes_count }}</td>
                        <td>Rs. {{ number_format((float) $row->salary, 0) }}</td>
                        <td>{{ $row->status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @elseif($type === 'class_wise')
        <table>
            <thead>
                <tr><th>Class</th><th>Academic Year</th><th>Teacher</th><th>Total</th><th>Active</th><th>Passed Out</th><th>Monthly Fee</th></tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                    <tr>
                        <td>{{ $row->display_name }}</td>
                        <td>{{ $row->academic_year }}</td>
                        <td>{{ $row->teacher?->full_name ?? '—' }}</td>
                        <td>{{ $row->students_count }}</td>
                        <td>{{ $row->active_students_count }}</td>
                        <td>{{ $row->passed_out_count }}</td>
                        <td>Rs. {{ number_format((float) $row->monthly_fee, 0) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <table>
            <thead>
                <tr><th>Receipt #</th><th>Student</th><th>Class</th><th>Month</th><th>Total</th><th>Paid</th><th>Remaining</th><th>Status</th></tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                    <tr>
                        <td>{{ $row->receipt_number }}</td>
                        <td>{{ $row->student?->student_name ?? 'N/A' }}</td>
                        <td>{{ $row->schoolClass?->class_name ?? '—' }}</td>
                        <td>{{ $row->fee_month }}</td>
                        <td>Rs. {{ number_format((float) $row->total_fee, 0) }}</td>
                        <td>Rs. {{ number_format((float) $row->paid_amount, 0) }}</td>
                        <td>Rs. {{ number_format((float) $row->remaining_amount, 0) }}</td>
                        <td>{{ $row->payment_status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
