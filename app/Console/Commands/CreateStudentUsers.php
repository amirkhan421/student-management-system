<?php

namespace App\Console\Commands;

use App\Models\Student;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateStudentUsers extends Command
{
    protected $signature = 'create:student-users';
    protected $description = 'Create user accounts for all students';

    public function handle()
    {
        $students = Student::whereDoesntHave('user')->get();
        $count = 0;

        foreach ($students as $student) {
            User::create([
                'name' => $student->full_name,
                'email' => $student->email,
                'password' => Hash::make('password123'),
                'role' => 'student',
                'student_id' => $student->id,
                'status' => 'active',
            ]);
            $count++;
        }

        $this->info("Created {$count} student user accounts!");
    }
}