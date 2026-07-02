<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AttendanceExport implements FromCollection, WithHeadings, WithMapping
{
    protected $classId, $date;

    public function __construct($classId, $date)
    {
        $this->classId = $classId;
        $this->date = $date;
    }

    public function collection()
    {
        return Attendance::with('student')
            ->where('class_id', $this->classId)
            ->whereDate('date', $this->date)
            ->get();
    }

    public function headings(): array
    {
        return ['#', 'Roll No', 'Student Name', 'Status', 'Date'];
    }

    public function map($attendance): array
    {
        static $num = 0;
        $num++;
        return [
            $num,
            $attendance->student->roll_no ?? 'N/A',
            $attendance->student->full_name ?? 'N/A',
            ucfirst($attendance->status),
            $attendance->date,
        ];
    }
}