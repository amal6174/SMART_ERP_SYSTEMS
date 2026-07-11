<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * All students across all trainer's batches.
     */
    public function index(Request $request)
    {
        $trainer  = Auth::user()->trainer;
        $batchIds = StudentBatch::where('trainer_id', $trainer->id)->pluck('id');

        $search   = $request->search;
        $batchId  = $request->batch_id;
        $batches  = StudentBatch::where('trainer_id', $trainer->id)->get();

        $students = Student::with(['user', 'course', 'batch'])
            ->whereIn('batch_id', $batchIds)
            ->when($search, function ($q) use ($search) {
                $q->where('roll_no', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'LIKE', "%{$search}%"));
            })
            ->when($batchId, fn($q) => $q->where('batch_id', $batchId))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('trainer.students.index', compact('students', 'batches', 'search', 'batchId'));
    }

    /**
     * Show a single student's profile + attendance for this trainer's batch.
     */
    public function show(Student $student)
    {
        $trainer  = Auth::user()->trainer;
        $batchIds = StudentBatch::where('trainer_id', $trainer->id)->pluck('id');

        if (!$batchIds->contains($student->batch_id)) {
            abort(403, 'You do not have access to this student.');
        }

        $student->load(['user', 'course', 'batch']);

        $attendances = $student->attendances()
            ->whereIn('batch_id', $batchIds)
            ->latest('attendance_date')
            ->get();

        $present = $attendances->where('status', 'Present')->count();
        $absent  = $attendances->where('status', 'Absent')->count();
        $late    = $attendances->where('status', 'Late')->count();
        $total   = $attendances->count();
        $rate    = $total > 0 ? round(($present / $total) * 100) : 0;

        return view('trainer.students.show', compact(
            'student', 'attendances', 'present', 'absent', 'late', 'total', 'rate'
        ));
    }
}
