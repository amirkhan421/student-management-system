<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ClassModelController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::resource('classes', App\Http\Controllers\ClassModelController::class);
    Route::resource('students', App\Http\Controllers\StudentController::class);
    Route::get('/attendance/get-students', [App\Http\Controllers\AttendanceController::class, 'getStudents'])->name('attendance.getStudents');
    Route::resource('attendance', App\Http\Controllers\AttendanceController::class);
    Route::resource('subjects', App\Http\Controllers\SubjectController::class);
    Route::resource('teachers', App\Http\Controllers\TeacherController::class);
    Route::get('/results/get-students', [App\Http\Controllers\ResultController::class, 'getStudents'])->name('results.getStudents');
    Route::get('/results/report-card', [App\Http\Controllers\ResultController::class, 'reportCard'])->name('results.report-card');
    Route::resource('results', App\Http\Controllers\ResultController::class);
    Route::post('/fees/{fee}/pay', [App\Http\Controllers\FeeController::class, 'payFee'])->name('fees.pay');
    Route::resource('fees', App\Http\Controllers\FeeController::class);
    Route::resource('timetables', App\Http\Controllers\TimetableController::class);
    Route::resource('parents', App\Http\Controllers\ParentController::class);
    Route::get('/parent/dashboard', [App\Http\Controllers\ParentController::class, 'dashboard'])->name('parent.dashboard');
    Route::get('/students/{student}/id-card', [App\Http\Controllers\StudentController::class, 'idCard'])->name('students.id-card');

    // Notification Routes
    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [App\Http\Controllers\NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('notifications.readAll');
    Route::get('/notifications/unread-count', [App\Http\Controllers\NotificationController::class, 'unreadCount'])->name('notifications.count');

    // SMS / Alert Routes (Direct - working)
    Route::get('/send-attendance-alert', function () {
        $notify = new \App\Services\NotificationService();
        $today = \Carbon\Carbon::today();
        
        $absentStudents = \App\Models\Attendance::with('student')
            ->whereDate('date', $today)
            ->where('status', 'absent')
            ->get();

        $count = 0;
        foreach ($absentStudents as $attendance) {
            $student = $attendance->student;
            if ($student) {
                $title = "⚠️ Attendance Alert";
                $message = "{$student->full_name} (Roll: {$student->roll_no}) was marked ABSENT on {$today->format('d M Y')}.";
                $result = $notify->sendToParent($student->id, $title, $message, 'attendance');
                if ($result) $count++;
            }
        }
        return redirect()->back()->with('success', "{$count} attendance alerts sent!");
    })->name('send.attendance.alert');

    Route::get('/send-fee-reminder', function () {
        $notify = new \App\Services\NotificationService();
        
        $dueFees = \App\Models\Fee::with('student')
            ->where('status', '!=', 'paid')
            ->whereDate('due_date', '>=', \Carbon\Carbon::today())
            ->whereDate('due_date', '<=', \Carbon\Carbon::today()->addDays(3))
            ->get();

        $count = 0;
        foreach ($dueFees as $fee) {
            $student = $fee->student;
            if ($student) {
                $dueAmount = $fee->amount - $fee->paid_amount;
                $title = "💰 Fee Reminder";
                $message = "Rs. {$dueAmount} due for {$fee->fee_type}. Due date: {$fee->due_date}.";
                $result = $notify->sendToParent($student->id, $title, $message, 'fee');
                if ($result) $count++;
            }
        }
        return redirect()->back()->with('success', "{$count} fee reminders sent!");
    })->name('send.fee.reminder');
});
Route::get('/reports', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
Route::get('/reports/class-student-list', [App\Http\Controllers\ReportController::class, 'classStudentList'])->name('reports.class-students');
Route::get('/reports/all-students', [App\Http\Controllers\ReportController::class, 'allStudents'])->name('reports.all-students');
Route::get('/reports/fee-report', [App\Http\Controllers\ReportController::class, 'feeReport'])->name('reports.fee');
Route::get('/reports/attendance-report', [App\Http\Controllers\ReportController::class, 'attendanceReport'])->name('reports.attendance');
Route::get('/reports/class-student-list-excel', [App\Http\Controllers\ReportController::class, 'classStudentListExcel'])->name('reports.class-students-excel');
Route::get('/reports/all-students-excel', [App\Http\Controllers\ReportController::class, 'allStudentsExcel'])->name('reports.all-students-excel');
Route::get('/reports/fee-report-excel', [App\Http\Controllers\ReportController::class, 'feeReportExcel'])->name('reports.fee-excel');
Route::get('/reports/attendance-report-excel', [App\Http\Controllers\ReportController::class, 'attendanceReportExcel'])->name('reports.attendance-excel');
// Student Dashboard
Route::get('/student/dashboard', [App\Http\Controllers\StudentDashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('student.dashboard');
    // Public Admission Routes
Route::get('/admissions', [App\Http\Controllers\AdmissionController::class, 'publicIndex'])->name('admissions.public');
Route::post('/admissions/apply', [App\Http\Controllers\AdmissionController::class, 'apply'])->name('admissions.apply');

// Admin Admission Routes
Route::middleware('auth')->group(function () {
    Route::get('/admin/admissions', [App\Http\Controllers\AdmissionController::class, 'adminIndex'])->name('admissions.admin');
    Route::get('/admin/admissions/{admission}', [App\Http\Controllers\AdmissionController::class, 'show'])->name('admissions.show');
    Route::post('/admin/admissions/{admission}/approve', [App\Http\Controllers\AdmissionController::class, 'approve'])->name('admissions.approve');
    Route::post('/admin/admissions/{admission}/reject', [App\Http\Controllers\AdmissionController::class, 'reject'])->name('admissions.reject');
});
require __DIR__.'/auth.php';