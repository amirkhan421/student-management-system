<?php

namespace App\Http\Controllers;

use App\Models\Result;
use App\Models\Student;
use App\Models\Subject;
use App\Models\ClassModel;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function index(Request $request)
    {
        $results = Result::with(['student', 'subject'])
            ->when($request->class_id, function($q) use ($request) {
                $q->whereHas('student', function($q) use ($request) {
                    $q->where('class_id', $request->class_id);
                });
            })
            ->when($request->exam_type, function($q) use ($request) {
                $q->where('exam_type', $request->exam_type);
            })
            ->latest()
            ->paginate(15);

        $classes = ClassModel::where('status', 'active')->get();
        return view('results.index', compact('results', 'classes'));
    }

    public function create()
    {
        $classes = ClassModel::where('status', 'active')->get();
        $subjects = Subject::all();
        return view('results.create', compact('classes', 'subjects'));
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
        'subject_id' => 'required|exists:subjects,id',
        'exam_type' => 'required|string',
        'student_id' => 'required|exists:students,id',
        'marks_obtained' => 'required|integer|min:0|max:100',
    ]);

    $percentage = ($request->marks_obtained / 100) * 100;
    
    if ($percentage >= 80) $grade = 'A+';
    elseif ($percentage >= 70) $grade = 'A';
    elseif ($percentage >= 60) $grade = 'B';
    elseif ($percentage >= 50) $grade = 'C';
    elseif ($percentage >= 40) $grade = 'D';
    else $grade = 'F';

    Result::create([
        'student_id' => $request->student_id,
        'subject_id' => $request->subject_id,
        'marks_obtained' => $request->marks_obtained,
        'total_marks' => 100,
        'exam_type' => $request->exam_type,
        'grade' => $grade,
    ]);

    return redirect()->route('results.index')
        ->with('success', 'Result saved successfully!');
}
    public function reportCard(Request $request)
    {
        $student = null;
        $results = collect();
        
        if ($request->student_id) {
            $student = Student::find($request->student_id);
            $results = Result::with('subject')
                ->where('student_id', $request->student_id)
                ->get();
        }

        $students = Student::where('status', 'active')->get();
        return view('results.report-card', compact('student', 'results', 'students'));
    }
}