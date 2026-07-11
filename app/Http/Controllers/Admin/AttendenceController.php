<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AttendanceRequest;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\StudentBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendenceController extends Controller
{
    public function index(Request $request)
    {
        $batchId = $request->batch_id;
        $date = $request->attendance_date;

        $batches = StudentBatch::orderBy('batch_name')->get();

        $attendances = Attendance::with([
            'student.user',
            'batch.course',
            'batch.trainer.user',
        ])
            ->when($batchId, function ($query) use ($batchId) {
                $query->where('batch_id', $batchId);
            })
            ->when($date, function ($query) use ($date) {
                $query->whereDate('attendance_date', $date);
            })
            ->latest('attendance_date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.attendence.index', compact('attendances', 'batches'));
    }

    public function create(Request $request)
    {
        $batches = StudentBatch::orderBy('batch_name')->get();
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

        return view('admin.attendence.create', compact(
            'batches',
            'students',
            'existingAttendance'
        ));
    }

    public function store(AttendanceRequest $request)
    {
        $batchId = $request->batch_id;
        $date = $request->attendance_date;

        $batchStudentIds = Student::where('batch_id', $batchId)->pluck('id');

        DB::transaction(function () use ($request, $batchId, $date, $batchStudentIds) {
            foreach ($request->attendance as $studentId => $status) {
                if (! $batchStudentIds->contains((int) $studentId)) {
                    continue;
                }

                Attendance::updateOrCreate(
                    [
                        'student_id' => $studentId,
                        'batch_id' => $batchId,
                        'attendance_date' => $date,
                    ],
                    [
                        'status' => $status,
                    ]
                );
            }
        });

        return redirect()
            ->route('attendance.index', [
                'batch_id' => $batchId,
                'attendance_date' => $date,
            ])
            ->with('success', 'Attendance saved successfully.');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return redirect()
            ->back()
            ->with('success', 'Attendance record deleted successfully.');
    }
}
