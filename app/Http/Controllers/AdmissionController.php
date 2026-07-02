<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\ClassModel;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdmissionController extends Controller
{
    // Public - Show open admissions
    public function publicIndex()
    {
        $sessions = Admission::where('status', 'pending')
            ->orWhere('status', 'approved')
            ->distinct()
            ->pluck('session');
        
        $classes = ClassModel::where('status', 'active')->get();
        return view('admissions.public', compact('sessions', 'classes'));
    }

    // Public - Apply for admission
    public function apply(Request $request)
    {
        $request->validate([
            'session' => 'required|string',
            'class_id' => 'required|exists:classes,id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'dob' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'father_name' => 'required|string|max:255',
            'father_phone' => 'nullable|string',
            'mother_name' => 'nullable|string',
            'previous_school' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();
        $data['status'] = 'pending';
        $data['parent_id'] = Auth::id();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('admissions', 'public');
        }

        Admission::create($data);

        return redirect()->back()->with('success', 'Application submitted successfully! We will review and get back to you.');
    }

    // Admin - View all applications
    public function adminIndex(Request $request)
    {
        $applications = Admission::with(['class'])
            ->when($request->session, fn($q) => $q->where('session', $request->session))
            ->when($request->class_id, fn($q) => $q->where('class_id', $request->class_id))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(20);

        $sessions = Admission::distinct()->pluck('session');
        $classes = ClassModel::all();
        
        return view('admissions.admin', compact('applications', 'sessions', 'classes'));
    }

    // Admin - Show application details
    public function show(Admission $admission)
    {
        $admission->load(['class']);
        return view('admissions.show', compact('admission'));
    }

    // Admin - Approve application
    public function approve(Request $request, Admission $admission)
    {
        $request->validate([
            'roll_no' => 'required|string|unique:students,roll_no',
        ]);

       // Create student from admission
$uniqueId = $admission->id . time() . rand(100, 999);
$studentEmail = 'student' . $uniqueId . '@school.com';
$student = Student::create([
    'first_name' => $admission->first_name,
    'last_name' => $admission->last_name,
    'roll_no' => $request->roll_no,
    'email' => $studentEmail,
    'phone' => $admission->phone,
    'dob' => $admission->dob,
    'gender' => $admission->gender,
    'address' => $admission->address,
    'class_id' => $admission->class_id,
    'admission_date' => now(),
    'status' => 'active',
    'photo' => $admission->photo,
]);

// Create parent user account
$parentEmail = 'parent' . $uniqueId . '@school.com';
$parentUser = User::create([
    'name' => $admission->father_name,
    'email' => $parentEmail,
    'password' => Hash::make('password123'),
    'role' => 'parent',
    'student_id' => $student->id,
    'status' => 'active',
]);

// Create student user account
User::create([
    'name' => $student->full_name,
    'email' => $studentEmail,
    'password' => Hash::make('password123'),
    'role' => 'student',
    'student_id' => $student->id,
    'status' => 'active',
]);

        // Update admission
        $admission->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'remarks' => 'Approved. Roll No: ' . $request->roll_no,
        ]);

        return redirect()->route('admissions.admin')->with('success', 'Application approved! Student and parent accounts created.');
    }

    // Admin - Reject application
    public function reject(Request $request, Admission $admission)
    {
        $admission->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'remarks' => $request->remarks ?? 'Application rejected.',
        ]);

        return redirect()->route('admissions.admin')->with('success', 'Application rejected.');
    }
}