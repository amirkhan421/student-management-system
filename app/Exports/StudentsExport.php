<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StudentsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $classId, $status;

    public function __construct($classId = null, $status = null)
    {
        $this->classId = $classId;
        $this->status = $status;
    }

    public function collection()
    {
        return Student::with('class')
            ->when($this->classId, fn($q) => $q->where('class_id', $this->classId))
            ->when($this->status, fn($q) => $q->where('status', $this->status))
            ->orderBy('roll_no')
            ->get();
    }

    public function headings(): array
    {
        return ['#', 'Roll No', 'Name', 'Class', 'Email', 'Phone', 'Gender', 'Admission Date', 'Status'];
    }

    public function map($student): array
    {
        static $num = 0;
        $num++;
        return [
            $num,
            $student->roll_no,
            $student->full_name,
            $student->class->class_name ?? 'N/A',
            $student->email,
            $student->phone,
            $student->gender,
            $student->admission_date,
            $student->status,
        ];
    }
}