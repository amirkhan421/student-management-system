<?php

namespace App\Jobs;

use App\Models\Attendance;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendAttendanceAlert implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(NotificationService $notify)
    {
        $today = Carbon::today();
        
        $absentStudents = Attendance::with('student')
            ->whereDate('date', $today)
            ->where('status', 'absent')
            ->get();

        foreach ($absentStudents as $attendance) {
            $student = $attendance->student;
            if ($student) {
                $title = "⚠️ Attendance Alert";
                $message = "{$student->full_name} (Roll: {$student->roll_no}) was marked ABSENT on {$today->format('d M Y')}.";
                $notify->sendToParent($student->id, $title, $message, 'attendance');
            }
        }
    }
}