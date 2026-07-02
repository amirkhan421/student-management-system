<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Attendance Report</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 30px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 15px; }
        .header h1 { margin: 0; color: #1a3a5c; font-size: 20px; }
        .info-box { background: #f8f9fa; padding: 10px; margin-bottom: 15px; border-radius: 5px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; font-size: 11px; }
        th { background: #1a3a5c; color: white; padding: 8px 6px; text-align: left; }
        td { padding: 6px; border-bottom: 1px solid #ddd; }
        .present { color: green; font-weight: bold; }
        .absent { color: red; font-weight: bold; }
        .late { color: orange; font-weight: bold; }
        .footer { text-align: center; margin-top: 20px; font-size: 10px; color: #999; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Student Management System</h1>
        <p>Attendance Report</p>
    </div>
    <div class="info-box">
        <strong>Class:</strong> {{ $class->class_name }} | 
        <strong>Date:</strong> {{ \Carbon\Carbon::parse($date)->format('d M Y') }}<br>
        <strong>Total:</strong> {{ $attendances->count() }} | 
        <strong>Present:</strong> {{ $attendances->where('status','present')->count() }} | 
        <strong>Absent:</strong> {{ $attendances->where('status','absent')->count() }} | 
        <strong>Late:</strong> {{ $attendances->where('status','late')->count() }}
    </div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Roll No</th>
                <th>Student Name</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $index => $att)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $att->student->roll_no ?? 'N/A' }}</td>
                <td>{{ $att->student->full_name ?? 'N/A' }}</td>
                <td class="{{ $att->status }}">{{ ucfirst($att->status) }}</td>
            </tr>
            @empty
            <tr><td colspan="4" style="text-align:center;">No attendance records for this date</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="footer">Generated on {{ date('d M Y, h:i A') }}</div>
</body>
</html>