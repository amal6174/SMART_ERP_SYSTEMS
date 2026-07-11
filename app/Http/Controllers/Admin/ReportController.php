<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Attendance;
use App\Models\Fee;
use App\Models\Course;
use App\Models\StudentBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Student Report — enrollments by course, monthly joins, status breakdown.
     */
    public function studentReport(Request $request)
    {
        $courseId  = $request->course_id;
        $fromDate  = $request->from_date;
        $toDate    = $request->to_date;

        // Total counts
        $totalStudents  = Student::count();
        $activeStudents = Student::whereHas('user', fn($q) => $q->where('status', 1))->count();
        $inactiveStudents = $totalStudents - $activeStudents;

        // Students by course
        $byCourse = Course::withCount('students')
            ->orderByDesc('students_count')
            ->get();

        // Monthly enrollment trend (current year)
        $monthlyEnrollments = Student::selectRaw('MONTH(joining_date) as month, COUNT(*) as count')
            ->whereYear('joining_date', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();

        // Fill all 12 months
        $enrollmentChart = [];
        for ($m = 1; $m <= 12; $m++) {
            $enrollmentChart[] = $monthlyEnrollments[$m] ?? 0;
        }

        // Filtered student list
        $students = Student::with(['user', 'course', 'batch'])
            ->when($courseId, fn($q) => $q->where('course_id', $courseId))
            ->when($fromDate,  fn($q) => $q->where('joining_date', '>=', $fromDate))
            ->when($toDate,    fn($q) => $q->where('joining_date', '<=', $toDate))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $courses = Course::all();

        return view('admin.reports.student', compact(
            'totalStudents', 'activeStudents', 'inactiveStudents',
            'byCourse', 'enrollmentChart', 'students', 'courses',
            'courseId', 'fromDate', 'toDate'
        ));
    }

    /**
     * Attendance Report — filter by batch/date range, present/absent/late stats.
     */
    public function attendanceReport(Request $request)
    {
        $batchId   = $request->batch_id;
        $fromDate  = $request->from_date  ?? now()->startOfMonth()->toDateString();
        $toDate    = $request->to_date    ?? now()->toDateString();

        // Overall stats for filter range
        $totalPresent = Attendance::where('status', 'Present')
            ->whereBetween('attendance_date', [$fromDate, $toDate])
            ->when($batchId, fn($q) => $q->where('batch_id', $batchId))
            ->count();

        $totalAbsent = Attendance::where('status', 'Absent')
            ->whereBetween('attendance_date', [$fromDate, $toDate])
            ->when($batchId, fn($q) => $q->where('batch_id', $batchId))
            ->count();

        $totalLate = Attendance::where('status', 'Late')
            ->whereBetween('attendance_date', [$fromDate, $toDate])
            ->when($batchId, fn($q) => $q->where('batch_id', $batchId))
            ->count();

        $totalRecords = $totalPresent + $totalAbsent + $totalLate;

        // Daily attendance trend
        $dailyStats = Attendance::selectRaw('attendance_date, status, COUNT(*) as count')
            ->whereBetween('attendance_date', [$fromDate, $toDate])
            ->when($batchId, fn($q) => $q->where('batch_id', $batchId))
            ->groupBy('attendance_date', 'status')
            ->orderBy('attendance_date')
            ->get()
            ->groupBy('attendance_date');

        // Per-student summary
        $studentSummary = Attendance::with('student.user')
            ->whereBetween('attendance_date', [$fromDate, $toDate])
            ->when($batchId, fn($q) => $q->where('batch_id', $batchId))
            ->get()
            ->groupBy('student_id')
            ->map(function ($records) {
                return [
                    'student'  => $records->first()->student,
                    'present'  => $records->where('status', 'Present')->count(),
                    'absent'   => $records->where('status', 'Absent')->count(),
                    'late'     => $records->where('status', 'Late')->count(),
                    'total'    => $records->count(),
                ];
            })
            ->sortByDesc(fn($r) => $r['present'])
            ->values();

        $batches = StudentBatch::with('course')->get();

        return view('admin.reports.attendance', compact(
            'totalPresent', 'totalAbsent', 'totalLate', 'totalRecords',
            'dailyStats', 'studentSummary', 'batches',
            'batchId', 'fromDate', 'toDate'
        ));
    }

    /**
     * Fee Report — collection totals, method breakdown, monthly trend, due list.
     */
    public function feeReport(Request $request)
    {
        $fromDate = $request->from_date ?? now()->startOfYear()->toDateString();
        $toDate   = $request->to_date   ?? now()->toDateString();

        // Summary totals
        $totalCollected = Fee::whereBetween('payment_date', [$fromDate, $toDate])->sum('paid_amount');
        $totalDue       = Fee::sum('due_amount');
        $totalRecords   = Fee::whereBetween('payment_date', [$fromDate, $toDate])->count();
        $totalStudentsWithFee = Fee::distinct('student_id')->count('student_id');

        // Payment method breakdown
        $byMethod = Fee::whereBetween('payment_date', [$fromDate, $toDate])
            ->selectRaw('payment_method, SUM(paid_amount) as total, COUNT(*) as count')
            ->groupBy('payment_method')
            ->get();

        // Monthly fee collection (current year)
        $monthlyFees = Fee::selectRaw('MONTH(payment_date) as month, SUM(paid_amount) as total')
            ->whereYear('payment_date', now()->year)
            ->whereNotNull('payment_date')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $feeChart = [];
        for ($m = 1; $m <= 12; $m++) {
            $feeChart[] = round($monthlyFees[$m] ?? 0, 2);
        }

        // Students with dues
        $studentsWithDue = Student::with(['user', 'course'])
            ->whereHas('fees', fn($q) => $q->where('due_amount', '>', 0))
            ->get()
            ->map(function ($student) {
                $student->total_paid = $student->fees->sum('paid_amount');
                $student->total_due  = $student->fees->max('total_fee') - $student->total_paid;
                $student->total_due  = max(0, $student->total_due);
                return $student;
            })
            ->filter(fn($s) => $s->total_due > 0)
            ->sortByDesc('total_due')
            ->values();

        // Recent payments in range
        $recentPayments = Fee::with(['student.user', 'student.course'])
            ->whereBetween('payment_date', [$fromDate, $toDate])
            ->latest('payment_date')
            ->limit(20)
            ->get();

        return view('admin.reports.fee', compact(
            'totalCollected', 'totalDue', 'totalRecords', 'totalStudentsWithFee',
            'byMethod', 'feeChart', 'studentsWithDue', 'recentPayments',
            'fromDate', 'toDate'
        ));
    }
}
