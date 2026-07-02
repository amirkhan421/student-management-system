<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ClassModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with('class');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('roll_no', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        $students = $query->paginate(10);
        $classes = ClassModel::where('status', 'active')->get();

        return view('students.index', compact('students', 'classes'));
    }

    public function create()
    {
        $classes = ClassModel::where('status', 'active')->get();
        return view('students.create', compact('classes'));
    }
    public function idCard(Student $student)
{
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('students.id-card', compact('student'));
    return $pdf->download('ID-Card-'.$student->roll_no.'.pdf');
}

   public function store(Request $request)
{
    $data = $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'roll_no' => 'required|unique:students',
        'email' => 'required|email|unique:students',
        'phone' => 'nullable|string',
        'dob' => 'nullable|date',
        'gender' => 'nullable|in:male,female,other',
        'address' => 'nullable|string',
        'class_id' => 'nullable|exists:classes,id',
        'admission_date' => 'required|date',
        'status' => 'required|in:active,inactive,graduated',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // Check class capacity
    if ($request->class_id) {
        $class = ClassModel::find($request->class_id);
        $currentStudents = Student::where('class_id', $request->class_id)->count();
        
        if ($currentStudents >= $class->capacity) {
            return redirect()->back()
                ->withInput()
                ->with('error', '❌ Class "' . $class->class_name . '" is full! Capacity: ' . $class->capacity . ' students. Cannot add more students.');
        }
    }

    if ($request->hasFile('photo')) {
        $data['photo'] = $request->file('photo')->store('students', 'public');
    }

    Student::create($data);

    return redirect()->route('students.index')
        ->with('success', 'Student added successfully!');
}

    public function edit(Student $student)
    {
        $classes = ClassModel::where('status', 'active')->get();
        return view('students.edit', compact('student', 'classes'));
    }

   public function update(Request $request, Student $student)
{
    $data = $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'roll_no' => 'required|unique:students,roll_no,'.$student->id,
        'email' => 'required|email|unique:students,email,'.$student->id,
        'phone' => 'nullable|string',
        'dob' => 'nullable|date',
        'gender' => 'nullable|in:male,female,other',
        'address' => 'nullable|string',
        'class_id' => 'nullable|exists:classes,id',
        'admission_date' => 'required|date',
        'status' => 'required|in:active,inactive,graduated',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // Check class capacity (only if class changed)
    if ($request->class_id && $request->class_id != $student->class_id) {
        $class = ClassModel::find($request->class_id);
        $currentStudents = Student::where('class_id', $request->class_id)->count();
        
        if ($currentStudents >= $class->capacity) {
            return redirect()->back()
                ->withInput()
                ->with('error', '❌ Class "' . $class->class_name . '" is full! Capacity: ' . $class->capacity . ' students. Cannot move student.');
        }
    }

    if ($request->hasFile('photo')) {
        if ($student->photo) {
            Storage::disk('public')->delete($student->photo);
        }
        $data['photo'] = $request->file('photo')->store('students', 'public');
    }

    $student->update($data);

    return redirect()->route('students.index')
        ->with('success', 'Student updated successfully!');
}

    public function destroy(Student $student)
    {
        if ($student->photo) {
            Storage::disk('public')->delete($student->photo);
        }
        $student->delete();
        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}