<?php

namespace App\Http\Controllers;

use App\Models\Timetable;
use App\Models\ClassModel;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;

class TimetableController extends Controller
{
    public function index(Request $request)
    {
        $classId = $request->class_id;
        $timetables = collect();
        $classes = ClassModel::where('status', 'active')->get();

        if ($classId) {
            $timetables = Timetable::with(['subject', 'teacher'])
                ->where('class_id', $classId)
                ->get()
                ->groupBy('day');
        }

        return view('timetables.index', compact('timetables', 'classes', 'classId'));
    }

    public function create()
    {
        $classes = ClassModel::where('status', 'active')->get();
        $subjects = Subject::all();
        $teachers = User::where('role', 'teacher')->where('status', 'active')->get();
        return view('timetables.create', compact('classes', 'subjects', 'teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'nullable|exists:users,id',
            'day' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'room_number' => 'nullable|string|max:50',
        ]);

        Timetable::create($request->all());

        return redirect()->route('timetables.index', ['class_id' => $request->class_id])
            ->with('success', 'Timetable entry added!');
    }

    public function destroy(Timetable $timetable)
    {
        $classId = $timetable->class_id;
        $timetable->delete();
        return redirect()->route('timetables.index', ['class_id' => $classId])
            ->with('success', 'Entry deleted!');
    }
}