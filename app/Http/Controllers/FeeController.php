<?php

namespace App\Http\Controllers;

use App\Models\Fee;
use App\Models\Student;
use App\Models\ClassModel;
use Illuminate\Http\Request;

class FeeController extends Controller
{
    public function index(Request $request)
    {
        $fees = Fee::with(['student', 'class'])
            ->when($request->class_id, function($q) use ($request) {
                $q->where('class_id', $request->class_id);
            })
            ->when($request->status, function($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->latest()
            ->paginate(15);

        $classes = ClassModel::where('status', 'active')->get();
        return view('fees.index', compact('fees', 'classes'));
    }

    public function create()
    {
        $classes = ClassModel::where('status', 'active')->get();
        $students = Student::where('status', 'active')->get();
        return view('fees.create', compact('classes', 'students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'class_id' => 'required|exists:classes,id',
            'fee_type' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
        ]);

        Fee::create([
            'student_id' => $request->student_id,
            'class_id' => $request->class_id,
            'fee_type' => $request->fee_type,
            'amount' => $request->amount,
            'due_date' => $request->due_date,
            'status' => 'unpaid',
        ]);

        return redirect()->route('fees.index')
            ->with('success', 'Fee record created!');
    }

    public function payFee(Request $request, Fee $fee)
    {
        $request->validate([
            'paid_amount' => 'required|numeric|min:0|max:'.$fee->amount,
        ]);

        $newPaid = $fee->paid_amount + $request->paid_amount;
        $status = 'partial';
        if ($newPaid >= $fee->amount) {
            $status = 'paid';
            $newPaid = $fee->amount;
        }

        $fee->update([
            'paid_amount' => $newPaid,
            'payment_date' => now(),
            'status' => $status,
        ]);

        return back()->with('success', 'Payment recorded!');
    }

    public function destroy(Fee $fee)
    {
        $fee->delete();
        return redirect()->route('fees.index')
            ->with('success', 'Fee record deleted!');
    }
}