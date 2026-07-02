<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\ClassModel;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $classes = ClassModel::where('status', 'active')->get();
        $attendances = Attendance::with(['student', 'class'])
            ->when($request->class_id, function($q) use ($request) {
                $q->where('class_id', $request->class_id);
            })
            ->when($request->date, function($q) use ($request) {
                $q->where('date', $request->date);
            })
            ->latest()
            ->paginate(15);

        return view('attendance.index', compact('attendances', 'classes'));
    }

    public function create()
    {
        $classes = ClassModel::where('status', 'active')->get();
        return view('attendance.create', compact('classes'));
    }

    public function getStudents(Request $request)
    {
        $students = Student::where('class_id', $request->class_id)
            ->where('status', 'active')
            ->get();
        return response()->json($students);
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'date' => 'required|date',
            'attendance' => 'required|array',
            'attendance.*' => 'in:present,absent,late',
        ]);

        foreach ($request->attendance as $student_id => $status) {
            Attendance::create([
                'student_id' => $student_id,
                'class_id' => $request->class_id,
                'date' => $request->date,
                'status' => $status,
            ]);
        }

        return redirect()->route('attendance.index')
            ->with('success', 'Attendance marked successfully!');
    }
}