<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\StudentBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    /**
     * Show attendance history for all trainer's batches.
     */
    public function index(Request $request)
    {
        $trainer  = Auth::user()->trainer;
        $batchIds = StudentBatch::where('trainer_id', $trainer->id)->pluck('id');
        $batches  = StudentBatch::where('trainer_id', $trainer->id)->get();

        $batchId  = $request->batch_id;
        $date     = $request->attendance_date;

        $attendances = Attendance::with(['student.user', 'batch.course'])
            ->whereIn('batch_id', $batchIds)
            ->when($batchId, fn($q) => $q->where('batch_id', $batchId))
            ->when($date, fn($q) => $q->whereDate('attendance_date', $date))
            ->latest('attendance_date')
            ->paginate(15)
            ->withQueryString();

        return view('trainer.attendance.index', compact('attendances', 'batches', 'batchId', 'date'));
    }

    /**
     * Show the mark attendance form.
     */
    public function create(Request $request)
    {
        $trainer  = Auth::user()->trainer;
        $batches  = StudentBatch::where('trainer_id', $trainer->id)->get();
        $students = collect();
        $existingAttendance = collect();

        if ($request->filled('batch_id')) {
            $students = Student::with('user')
                ->where('batch_id', $request->batch_id)
                ->orderBy('roll_no')
                ->get();

            if ($request->filled('attendance_date')) {
                $existingAttendance = Attendance::where('batch_id', $request->batch_id)
                    ->whereDate('attendance_date', $request->attendance_date)
                    ->pluck('status', 'student_id');
            }
        }

        return view('trainer.attendance.create', compact(
            'batches', 'students', 'existingAttendance'
        ));
    }

    /**
     * Save attendance records.
     */
    public function store(Request $request)
    {
        $request->validate([
            'batch_id'        => 'required|exists:student_batches,id',
            'attendance_date' => 'required|date',
            'attendance'      => 'required|array',
        ]);

        $trainer  = Auth::user()->trainer;
        $batchIds = StudentBatch::where('trainer_id', $trainer->id)->pluck('id');

        // Security: only allow saving for trainer's own batches
        if (!$batchIds->contains((int) $request->batch_id)) {
            abort(403, 'Access denied.');
        }

        $batchStudentIds = Student::where('batch_id', $request->batch_id)->pluck('id');

        DB::transaction(function () use ($request, $batchStudentIds) {
            foreach ($request->attendance as $studentId => $status) {
                if (!$batchStudentIds->contains((int) $studentId)) continue;

                Attendance::updateOrCreate(
                    [
                        'student_id'      => $studentId,
                        'batch_id'        => $request->batch_id,
                        'attendance_date' => $request->attendance_date,
                    ],
                    ['status' => $status]
                );
            }
        });

        return redirect()
            ->route('trainer.attendance.index', [
                'batch_id'        => $request->batch_id,
                'attendance_date' => $request->attendance_date,
            ])
            ->with('success', 'Attendance saved successfully.');
    }
}
