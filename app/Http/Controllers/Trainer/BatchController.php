<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\StudentBatch;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;

class BatchController extends Controller
{
    /**
     * List all batches assigned to this trainer.
     */
    public function index()
    {
        $trainer = Auth::user()->trainer;

        $batches = StudentBatch::with(['course', 'students.user'])
            ->where('trainer_id', $trainer->id)
            ->latest()
            ->get();

        return view('trainer.batches.index', compact('batches'));
    }

    /**
     * Show details of a single batch — students + attendance summary.
     */
    public function show(StudentBatch $batch)
    {
        $trainer = Auth::user()->trainer;

        // Security: only allow trainer's own batches
        if ($batch->trainer_id !== $trainer->id) {
            abort(403, 'You do not have access to this batch.');
        }

        $batch->load(['course', 'students.user', 'students.attendances' => function ($q) use ($batch) {
            $q->where('batch_id', $batch->id);
        }]);

        // Per-student attendance summary
        $studentStats = $batch->students->map(function ($student) use ($batch) {
            $records = $student->attendances;
            return [
                'student'  => $student,
                'present'  => $records->where('status', 'Present')->count(),
                'absent'   => $records->where('status', 'Absent')->count(),
                'late'     => $records->where('status', 'Late')->count(),
                'total'    => $records->count(),
            ];
        });

        return view('trainer.batches.show', compact('batch', 'studentStats'));
    }
}
