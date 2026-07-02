<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Fee Report</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 30px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 15px; }
        .header h1 { margin: 0; color: #1a3a5c; font-size: 20px; }
        table { width: 100%; border-collapse: collapse; font-size: 10px; }
        th { background: #1a3a5c; color: white; padding: 6px 4px; text-align: left; }
        td { padding: 5px 4px; border-bottom: 1px solid #ddd; }
        .paid { color: green; font-weight: bold; }
        .unpaid { color: red; font-weight: bold; }
        .partial { color: orange; font-weight: bold; }
        .footer { text-align: center; margin-top: 20px; font-size: 10px; color: #999; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Student Management System</h1>
        <p>Fee Collection Report {{ $class ? '- Class: '.$class->class_name : '' }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Student</th>
                <th>Class</th>
                <th>Fee Type</th>
                <th>Amount</th>
                <th>Paid</th>
                <th>Due</th>
                <th>Due Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @php $totalAmount = 0; $totalPaid = 0; @endphp
            @forelse($fees as $index => $fee)
            @php $totalAmount += $fee->amount; $totalPaid += $fee->paid_amount; @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $fee->student->full_name ?? 'N/A' }}</td>
                <td>{{ $fee->class->class_name ?? 'N/A' }}</td>
                <td>{{ $fee->fee_type }}</td>
                <td>Rs. {{ number_format($fee->amount) }}</td>
                <td>Rs. {{ number_format($fee->paid_amount) }}</td>
                <td>Rs. {{ number_format($fee->amount - $fee->paid_amount) }}</td>
                <td>{{ $fee->due_date }}</td>
                <td class="{{ $fee->status }}">{{ ucfirst($fee->status) }}</td>
            </tr>
            @empty
            <tr><td colspan="9" style="text-align:center;">No fee records</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="font-weight:bold; background:#f0f0f0;">
                <td colspan="4">Total</td>
                <td>Rs. {{ number_format($totalAmount) }}</td>
                <td>Rs. {{ number_format($totalPaid) }}</td>
                <td>Rs. {{ number_format($totalAmount - $totalPaid) }}</td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
    </table>
    <div class="footer">Generated on {{ date('d M Y, h:i A') }}</div>
</body>
</html>