<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ClassModel;
use App\Models\Fee;
use App\Models\Result;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $totalClasses = ClassModel::count();
        $activeStudents = Student::where('status', 'active')->count();
        $recentStudents = Student::with('class')->latest()->take(5)->get();
        
        // Fee collection data
        $totalFees = Fee::sum('amount');
        $collectedFees = Fee::sum('paid_amount');
        $pendingFees = $totalFees - $collectedFees;
        
        // Students per class for chart
        $classNames = ClassModel::withCount('students')->get()->pluck('class_name');
        $studentCounts = ClassModel::withCount('students')->get()->pluck('students_count');
        
        // Fee collection for chart
        $feeCollected = Fee::where('status', 'paid')->sum('paid_amount');
        $feeUnpaid = Fee::where('status', 'unpaid')->sum('amount');
        $feePartial = Fee::where('status', 'partial')->sum('amount') - Fee::where('status', 'partial')->sum('paid_amount');
        
        // Results summary
        $totalResults = Result::count();
        $avgMarks = Result::avg('marks_obtained');

        // ===== NEW CHARTS DATA =====
        
        // Monthly Attendance Trends (last 6 months)
        $attendanceMonths = collect();
        $attendancePercentages = collect();
        
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthName = $month->format('M Y');
            $total = Attendance::whereYear('date', $month->year)
                ->whereMonth('date', $month->month)->count();
            $present = Attendance::whereYear('date', $month->year)
                ->whereMonth('date', $month->month)
                ->where('status', 'present')->count();
            $percentage = $total > 0 ? round(($present / $total) * 100, 1) : 0;
            
            $attendanceMonths->push($monthName);
            $attendancePercentages->push($percentage);
        }

        // Daily Attendance (last 7 days)
        $dailyLabels = collect();
        $dailyPresent = collect();
        $dailyAbsent = collect();
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dailyLabels->push($date->format('D d M'));
            $dailyPresent->push(Attendance::whereDate('date', $date)->where('status', 'present')->count());
            $dailyAbsent->push(Attendance::whereDate('date', $date)->where('status', 'absent')->count());
        }

        // Fee Collection Trends (last 6 months)
        $feeMonths = collect();
        $feeMonthlyCollections = collect();
        
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $feeMonths->push($month->format('M Y'));
            $feeMonthlyCollections->push(
                Fee::whereYear('payment_date', $month->year)
                    ->whereMonth('payment_date', $month->month)
                    ->sum('paid_amount')
            );
        }

        // Exam Performance (average by subject)
        $subjectNames = collect();
        $subjectAverages = collect();
        
        $subjectResults = Result::with('subject')
            ->select('subject_id', DB::raw('AVG(marks_obtained) as avg_marks'))
            ->groupBy('subject_id')
            ->get();
            
        foreach ($subjectResults as $sr) {
            $subjectNames->push($sr->subject->subject_name ?? 'N/A');
            $subjectAverages->push(round($sr->avg_marks, 1));
        }
$pendingAdmissions = \App\Models\Admission::where('status', 'pending')->count();
$approvedAdmissions = \App\Models\Admission::where('status', 'approved')->count();
        return view('dashboard', compact(
            'totalStudents', 'totalClasses', 'activeStudents', 'recentStudents',
            'totalFees', 'collectedFees', 'pendingFees',
            'classNames', 'studentCounts',
            'feeCollected', 'feeUnpaid', 'feePartial',
            'totalResults', 'avgMarks',
            'attendanceMonths', 'attendancePercentages',
            'dailyLabels', 'dailyPresent', 'dailyAbsent',
            'feeMonths', 'feeMonthlyCollections',
            'subjectNames', 'subjectAverages', 'pendingAdmissions', 'approvedAdmissions'
        ));
    }
}