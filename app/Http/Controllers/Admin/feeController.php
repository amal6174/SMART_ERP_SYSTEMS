<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FeeRequest;
use App\Models\Fee;
use App\Models\Student;
use Illuminate\Http\Request;

class feeController extends Controller
{
    /**
     * All fee records with search.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $fees = Fee::with(['student.user', 'student.course'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('student.user', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%");
                })->orWhereHas('student', function ($q) use ($search) {
                    $q->where('roll_no', 'LIKE', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.fees.index', compact('fees', 'search'));
    }

    /**
     * Show the collect fee form.
     */
    public function create(Request $request)
    {
        $students = Student::with(['user', 'course'])->get();

        // Pre-select student if coming from student profile
        $selectedStudent = null;
        if ($request->student_id) {
            $selectedStudent = Student::with(['user', 'course', 'fees'])->find($request->student_id);
        }

        return view('admin.fees.create', compact('students', 'selectedStudent'));
    }

    /**
     * Store a new fee payment record.
     */
    public function store(FeeRequest $request)
    {
        $student   = Student::findOrFail($request->student_id);
        $paidTotal = $student->fees()->sum('paid_amount') + $request->paid_amount;
        $due       = max(0, $request->total_fee - $paidTotal);
        $status    = $due <= 0 ? 1 : 0; // 1 = paid, 0 = due

        Fee::create([
            'student_id'     => $request->student_id,
            'total_fee'      => $request->total_fee,
            'paid_amount'    => $request->paid_amount,
            'due_amount'     => $due,
            'status'         => $status,
            'payment_method' => $request->payment_method,
            'payment_date'   => $request->payment_date,
            'remarks'        => $request->remarks,
        ]);

        return redirect()
            ->route('fees.index')
            ->with('success', 'Fee payment recorded successfully.');
    }

    /**
     * Payment history for a specific student.
     */
    public function show(Student $student)
    {
        $student->load(['user', 'course', 'fees' => function ($q) {
            $q->latest();
        }]);

        $totalFee   = $student->fees->max('total_fee') ?? 0;
        $paidAmount = $student->fees->sum('paid_amount');
        $dueAmount  = max(0, $totalFee - $paidAmount);

        return view('admin.fees.show', compact('student', 'totalFee', 'paidAmount', 'dueAmount'));
    }

    /**
     * Students with outstanding dues.
     */
    public function due()
    {
        $students = Student::with(['user', 'course', 'fees'])
            ->get()
            ->filter(function ($student) {
                $totalFee   = $student->fees->max('total_fee') ?? 0;
                $paidAmount = $student->fees->sum('paid_amount');
                return ($totalFee - $paidAmount) > 0;
            })
            ->values();

        return view('admin.fees.due', compact('students'));
    }

    /**
     * Delete a fee record.
     */
    public function destroy(Fee $fee)
    {
        $fee->delete();

        return redirect()
            ->route('fees.index')
            ->with('success', 'Fee record deleted successfully.');
    }
}
