<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>All Students Report</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 30px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 15px; }
        .header h1 { margin: 0; color: #1a3a5c; font-size: 20px; }
        .header p { margin: 5px 0; color: #666; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; font-size: 10px; }
        th { background: #1a3a5c; color: white; padding: 6px 4px; text-align: left; }
        td { padding: 5px 4px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) { background: #f8f9fa; }
        .footer { text-align: center; margin-top: 20px; font-size: 10px; color: #999; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Student Management System</h1>
        <p>All Students Report {{ $class ? '- Class: '.$class->class_name : '' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Roll No</th>
                <th>Name</th>
                <th>Class</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Admission Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $index => $s)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $s->roll_no }}</td>
                <td>{{ $s->full_name }}</td>
                <td>{{ $s->class->class_name ?? 'N/A' }}</td>
                <td>{{ $s->email }}</td>
                <td>{{ $s->phone ?? 'N/A' }}</td>
                <td>{{ $s->admission_date }}</td>
                <td>{{ ucfirst($s->status) }}</td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;">No students found</td></tr>
            @endforelse
        </tbody>
    </table>
    <p>Total: {{ $students->count() }} students</p>
    <div class="footer">Generated on {{ date('d M Y, h:i A') }}</div>
</body>
</html>