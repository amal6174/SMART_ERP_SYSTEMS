<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\StudentBatch;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $trainer  = Auth::user()->trainer;
        $batches  = StudentBatch::with(['course', 'students.user'])
            ->where('trainer_id', $trainer->id)
            ->get();

        $totalBatches  = $batches->count();
        $totalStudents = $batches->sum(fn($b) => $b->students->count());
        $activeBatches = $batches->where('status', 1)->count();

        // Attendance this month across trainer's batches
        $batchIds = $batches->pluck('id');

        $presentThisMonth = Attendance::whereIn('batch_id', $batchIds)
            ->where('status', 'Present')
            ->whereMonth('attendance_date', now()->month)
            ->whereYear('attendance_date', now()->year)
            ->count();

        $absentThisMonth = Attendance::whereIn('batch_id', $batchIds)
            ->where('status', 'Absent')
            ->whereMonth('attendance_date', now()->month)
            ->whereYear('attendance_date', now()->year)
            ->count();

        $lateThisMonth = Attendance::whereIn('batch_id', $batchIds)
            ->where('status', 'Late')
            ->whereMonth('attendance_date', now()->month)
            ->whereYear('attendance_date', now()->year)
            ->count();

        // Monthly attendance chart (present only, current year)
        $monthlyPresent = Attendance::whereIn('batch_id', $batchIds)
            ->where('status', 'Present')
            ->whereYear('attendance_date', now()->year)
            ->selectRaw('MONTH(attendance_date) as month, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $attendanceChart = [];
        for ($m = 1; $m <= 12; $m++) {
            $attendanceChart[] = $monthlyPresent[$m] ?? 0;
        }

        // Recent attendance records
        $recentAttendance = Attendance::with(['student.user', 'batch'])
            ->whereIn('batch_id', $batchIds)
            ->latest('attendance_date')
            ->take(8)
            ->get();

        return view('trainer.dashboard', compact(
            'trainer', 'batches',
            'totalBatches', 'totalStudents', 'activeBatches',
            'presentThisMonth', 'absentThisMonth', 'lateThisMonth',
            'attendanceChart', 'recentAttendance'
        ));
    }
}
