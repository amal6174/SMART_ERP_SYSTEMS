<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user    = Auth::user();
        $student = $user->student()->with(['course', 'batch.trainer.user'])->first();

        if (!$student) {
            return view('student.dashboard', [
                'student'         => null,
                'present'         => 0, 'absent' => 0, 'late' => 0,
                'totalFee'        => 0, 'paidAmount' => 0, 'dueAmount' => 0,
                'attendanceChart' => array_fill(0, 12, 0),
                'recentAttendance'=> collect(),
                'placement'       => null,
                'attendRate'      => 0,
            ]);
        }

        // Attendance stats
        $attendances    = $student->attendances()->with('batch')->get();
        $present        = $attendances->where('status', 'Present')->count();
        $absent         = $attendances->where('status', 'Absent')->count();
        $late           = $attendances->where('status', 'Late')->count();
        $total          = $attendances->count();
        $attendRate     = $total > 0 ? round(($present / $total) * 100) : 0;

        // Monthly attendance chart (present, current year)
        $monthlyRaw = $student->attendances()
            ->where('status', 'Present')
            ->whereYear('attendance_date', now()->year)
            ->selectRaw('MONTH(attendance_date) as month, COUNT(*) as count')
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $attendanceChart = [];
        for ($m = 1; $m <= 12; $m++) {
            $attendanceChart[] = $monthlyRaw[$m] ?? 0;
        }

        // Fee summary
        $fees       = $student->fees;
        $totalFee   = $fees->max('total_fee') ?? 0;
        $paidAmount = $fees->sum('paid_amount');
        $dueAmount  = max(0, $totalFee - $paidAmount);

        // Recent attendance
        $recentAttendance = $student->attendances()
            ->with('batch')
            ->latest('attendance_date')
            ->take(7)
            ->get();

        // Latest placement
        $placement = $student->placements()->latest()->first();

        return view('student.dashboard', compact(
            'student', 'present', 'absent', 'late', 'attendRate',
            'attendanceChart', 'totalFee', 'paidAmount', 'dueAmount',
            'recentAttendance', 'placement'
        ));
    }
}
