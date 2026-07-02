<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ClassModel;
use Illuminate\Http\Request;

class ClassModelController extends Controller
{
    public function index()
    {
        $classes = ClassModel::with('teacher')->paginate(10);
        return view('classes.index', compact('classes'));
    }

    public function create()
    {
        $teachers = User::where('role', 'teacher')->where('status', 'active')->get();
        return view('classes.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_name' => 'required|string|max:255',
            'section' => 'nullable|string|max:10',
            'capacity' => 'required|integer|min:1',
            'room_number' => 'nullable|string|max:50',
            'teacher_id' => 'nullable|exists:users,id',
            'status' => 'required|in:active,inactive'
        ]);

        ClassModel::create($request->all());

        return redirect()->route('classes.index')
            ->with('success', 'Class created successfully!');
    }

    public function edit(ClassModel $class)
    {
        $teachers = User::where('role', 'teacher')->where('status', 'active')->get();
        return view('classes.edit', compact('class', 'teachers'));
    }

    public function update(Request $request, ClassModel $class)
    {
        $request->validate([
            'class_name' => 'required|string|max:255',
            'section' => 'nullable|string|max:10',
            'capacity' => 'required|integer|min:1',
            'room_number' => 'nullable|string|max:50',
            'teacher_id' => 'nullable|exists:users,id',
            'status' => 'required|in:active,inactive'
        ]);

        $class->update($request->all());

        return redirect()->route('classes.index')
            ->with('success', 'Class updated successfully!');
    }

    public function destroy(ClassModel $class)
    {
        $class->delete();
        return redirect()->route('classes.index')
            ->with('success', 'Class deleted successfully!');
    }
}