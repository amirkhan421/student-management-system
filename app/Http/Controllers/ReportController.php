<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ClassModel;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\StudentsExport;
use App\Exports\FeesExport;
use App\Exports\AttendanceExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    // Report selection page
    public function index()
    {
        $classes = ClassModel::where('status', 'active')->get();
        return view('reports.index', compact('classes'));
    }
    // Class Student List Excel
public function classStudentListExcel(Request $request)
{
    $request->validate(['class_id' => 'required|exists:classes,id']);
    $class = ClassModel::find($request->class_id);
    return Excel::download(new StudentsExport($request->class_id), 'Class-'.$class->class_name.'-Students.xlsx');
}
// All Students Excel
public function allStudentsExcel(Request $request)
{
    return Excel::download(new StudentsExport($request->class_id, $request->status), 'All-Students.xlsx');
}

// Fee Report Excel
public function feeReportExcel(Request $request)
{
    return Excel::download(new FeesExport($request->class_id, $request->status), 'Fee-Report.xlsx');
}

// Attendance Report Excel
public function attendanceReportExcel(Request $request)
{
    $request->validate(['class_id' => 'required', 'date' => 'required|date']);
    return Excel::download(new AttendanceExport($request->class_id, $request->date), 'Attendance-'.$request->date.'.xlsx');
}

    // Class-wise student list PDF
    public function classStudentList(Request $request)
    {
        $request->validate(['class_id' => 'required|exists:classes,id']);
        
        $class = ClassModel::with(['students' => function($q) {
            $q->orderBy('roll_no');
        }, 'teacher'])->find($request->class_id);
        
        $students = $class->students;
        
        $pdf = Pdf::loadView('reports.class-student-list', compact('class', 'students'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('Class-'.$class->class_name.'-Student-List.pdf');
    }

    // All students report
    public function allStudents(Request $request)
    {
        $students = Student::with('class')
            ->when($request->class_id, function($q) use ($request) {
                $q->where('class_id', $request->class_id);
            })
            ->when($request->status, function($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->orderBy('roll_no')
            ->get();
        
        $class = $request->class_id ? ClassModel::find($request->class_id) : null;
        
        $pdf = Pdf::loadView('reports.all-students', compact('students', 'class'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('All-Students-Report.pdf');
    }

    // Fee collection report
    public function feeReport(Request $request)
    {
        $fees = \App\Models\Fee::with(['student', 'class'])
            ->when($request->class_id, function($q) use ($request) {
                $q->where('class_id', $request->class_id);
            })
            ->when($request->status, function($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->orderBy('due_date')
            ->get();
        
        $class = $request->class_id ? ClassModel::find($request->class_id) : null;
        
        $pdf = Pdf::loadView('reports.fee-report', compact('fees', 'class'));
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download('Fee-Report.pdf');
    }

    // Attendance report
    public function attendanceReport(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'date' => 'required|date',
        ]);
        
        $class = ClassModel::find($request->class_id);
        $date = $request->date;
        
        $attendances = \App\Models\Attendance::with('student')
            ->where('class_id', $request->class_id)
            ->whereDate('date', $date)
            ->get();
        
        $pdf = Pdf::loadView('reports.attendance-report', compact('attendances', 'class', 'date'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('Attendance-Report-'.$date.'.pdf');
    }
}