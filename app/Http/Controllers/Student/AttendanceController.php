<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $student  = Auth::user()->student;
        $month    = $request->month ?? now()->month;
        $year     = $request->year  ?? now()->year;

        $attendances = $student->attendances()
            ->with('batch')
            ->whereMonth('attendance_date', $month)
            ->whereYear('attendance_date',  $year)
            ->orderBy('attendance_date')
            ->get();

        $present = $attendances->where('status', 'Present')->count();
        $absent  = $attendances->where('status', 'Absent')->count();
        $late    = $attendances->where('status', 'Late')->count();
        $total   = $attendances->count();
        $rate    = $total > 0 ? round(($present / $total) * 100) : 0;

        // All-time overall stats
        $allAttendances = $student->attendances()->get();
        $overallPresent = $allAttendances->where('status', 'Present')->count();
        $overallTotal   = $allAttendances->count();
        $overallRate    = $overallTotal > 0 ? round(($overallPresent / $overallTotal) * 100) : 0;

        // Generate month/year options for filter
        $years  = range(now()->year, now()->year - 2);
        $months = collect(range(1, 12))->mapWithKeys(fn($m) => [$m => date('F', mktime(0,0,0,$m,1))]);

        return view('student.attendance.index', compact(
            'attendances', 'present', 'absent', 'late', 'total', 'rate',
            'overallPresent', 'overallTotal', 'overallRate',
            'month', 'year', 'months', 'years'
        ));
    }
}
