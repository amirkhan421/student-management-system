<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Result;
use App\Models\Fee;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ParentController extends Controller
{
    // List all parents (Admin)
    public function index()
    {
        $parents = User::with('student')->where('role', 'parent')->paginate(10);
        return view('parents.index', compact('parents'));
    }

    // Add new parent (Admin)
    public function create()
    {
        $students = Student::where('status', 'active')->get();
        return view('parents.create', compact('students'));
    }

    // Store parent (Admin)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string|max:20',
            'student_id' => 'required|exists:students,id',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'student_id' => $request->student_id,
            'password' => Hash::make($request->password),
            'role' => 'parent',
            'status' => 'active',
        ]);

        return redirect()->route('parents.index')
            ->with('success', 'Parent account created successfully!');
    }

    // Parent Dashboard - View own child's progress
    public function dashboard()
    {
        $parent = Auth::user();
        $student = $parent->student;

        if (!$student) {
            return view('parents.dashboard', ['student' => null]);
        }

        // Student Results
        $results = Result::with('subject')
            ->where('student_id', $student->id)
            ->latest()
            ->get();

        // Fee Status
        $fees = Fee::where('student_id', $student->id)->latest()->get();
        $totalFee = $fees->sum('amount');
        $paidFee = $fees->sum('paid_amount');

        // Attendance Summary
        $totalDays = Attendance::where('student_id', $student->id)->count();
        $presentDays = Attendance::where('student_id', $student->id)->where('status', 'present')->count();
        $attendancePercent = $totalDays > 0 ? round(($presentDays / $totalDays) * 100) : 0;

        return view('parents.dashboard', compact(
            'student', 'results', 'fees', 
            'totalFee', 'paidFee', 'attendancePercent', 'totalDays', 'presentDays'
        ));
    }

    // Delete parent (Admin)
    public function destroy(User $parent)
    {
        $parent->delete();
        return redirect()->route('parents.index')
            ->with('success', 'Parent deleted!');
    }
}