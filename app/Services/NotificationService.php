<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    public function sendToUser($userId, $title, $message, $type = 'general')
    {
        return Notification::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
        ]);
    }

    public function sendToParent($studentId, $title, $message, $type = 'general')
    {
        $parent = User::where('student_id', $studentId)
            ->where('role', 'parent')
            ->first();

        if ($parent) {
            return $this->sendToUser($parent->id, $title, $message, $type);
        }
        return false;
    }

    public function sendToStudent($studentId, $title, $message, $type = 'general')
    {
        // Student ko bhi user banana padega, abhi ke liye parent ke through
        return $this->sendToParent($studentId, $title, $message, $type);
    }
}