<?php

namespace App\Exports;

use App\Models\Fee;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class FeesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $classId, $status;

    public function __construct($classId = null, $status = null)
    {
        $this->classId = $classId;
        $this->status = $status;
    }

    public function collection()
    {
        return Fee::with(['student', 'class'])
            ->when($this->classId, fn($q) => $q->where('class_id', $this->classId))
            ->when($this->status, fn($q) => $q->where('status', $this->status))
            ->get();
    }

    public function headings(): array
    {
        return ['#', 'Student', 'Class', 'Fee Type', 'Amount', 'Paid', 'Due', 'Due Date', 'Status'];
    }

    public function map($fee): array
    {
        static $num = 0;
        $num++;
        return [
            $num,
            $fee->student->full_name ?? 'N/A',
            $fee->class->class_name ?? 'N/A',
            $fee->fee_type,
            $fee->amount,
            $fee->paid_amount,
            $fee->amount - $fee->paid_amount,
            $fee->due_date,
            $fee->status,
        ];
    }
}