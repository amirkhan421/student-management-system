<?php

namespace App\Http\Controllers;

use App\Models\Result;
use App\Models\Fee;
use App\Models\Attendance;
use App\Models\Timetable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $student = $user->studentProfile;

        if (!$student) {
            return view('student-dashboard', ['student' => null]);
        }

        // Results
        $results = Result::with('subject')
            ->where('student_id', $student->id)
            ->latest()
            ->get();

        // Fee Status
        $fees = Fee::where('student_id', $student->id)->latest()->get();
        $totalFee = $fees->sum('amount');
        $paidFee = $fees->sum('paid_amount');

        // Attendance
        $totalDays = Attendance::where('student_id', $student->id)->count();
        $presentDays = Attendance::where('student_id', $student->id)->where('status', 'present')->count();
        $absentDays = Attendance::where('student_id', $student->id)->where('status', 'absent')->count();
        $attendancePercent = $totalDays > 0 ? round(($presentDays / $totalDays) * 100) : 0;

        // This month attendance
        $thisMonth = Attendance::where('student_id', $student->id)
            ->whereYear('date', now()->year)
            ->whereMonth('date', now()->month)
            ->count();
        $thisMonthPresent = Attendance::where('student_id', $student->id)
            ->whereYear('date', now()->year)
            ->whereMonth('date', now()->month)
            ->where('status', 'present')
            ->count();

        // Today's Timetable
        $today = strtolower(now()->format('l'));
        $timetable = Timetable::with(['subject', 'teacher'])
            ->where('class_id', $student->class_id)
            ->where('day', $today)
            ->orderBy('start_time')
            ->get();

// Full week timetable
$weekTimetable = Timetable::with(['subject', 'teacher'])
    ->where('class_id', $student->class_id)
    ->orderBy('day')
    ->orderBy('start_time')
    ->get()
    ->groupBy('day');

    return view('student-dashboard', compact(
    'student', 'results', 'fees', 'totalFee', 'paidFee',
    'totalDays', 'presentDays', 'absentDays', 'attendancePercent',
    'thisMonth', 'thisMonthPresent', 'timetable', 'today', 'weekTimetable'
));


    }
}