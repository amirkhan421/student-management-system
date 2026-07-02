<?php

namespace App\Jobs;

use App\Models\Fee;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendFeeReminder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(NotificationService $notify)
    {
        $dueFees = Fee::with('student')
            ->where('status', '!=', 'paid')
            ->whereDate('due_date', '>=', Carbon::today())
            ->whereDate('due_date', '<=', Carbon::today()->addDays(3))
            ->get();

        foreach ($dueFees as $fee) {
            $student = $fee->student;
            if ($student) {
                $dueAmount = $fee->amount - $fee->paid_amount;
                $title = "💰 Fee Reminder";
                $message = "Rs. {$dueAmount} due for {$fee->fee_type}. Due date: {$fee->due_date}.";
                $notify->sendToParent($student->id, $title, $message, 'fee');
            }
        }
    }
}