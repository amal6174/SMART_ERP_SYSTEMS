<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Trainer;
use App\Models\Course;
use App\Models\Fee;
use App\Models\Attendance;
use App\Models\Placement;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ── Stat cards ──────────────────────────────────────────
        $students  = Student::count();
        $trainers  = Trainer::count();
        $courses   = Course::count();
        $revenue   = Fee::sum('paid_amount');

        // ── Monthly student enrollments (current year, bar chart) ─
        $monthlyEnrollmentsRaw = Student::selectRaw('MONTH(joining_date) as month, COUNT(*) as count')
            ->whereYear('joining_date', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $monthlyEnrollments = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyEnrollments[] = $monthlyEnrollmentsRaw[$m] ?? 0;
        }

        // ── Attendance this month (donut chart) ──────────────────
        $attendancePresent = Attendance::where('status', 'Present')
            ->whereMonth('attendance_date', now()->month)
            ->whereYear('attendance_date', now()->year)
            ->count();

        $attendanceAbsent = Attendance::where('status', 'Absent')
            ->whereMonth('attendance_date', now()->month)
            ->whereYear('attendance_date', now()->year)
            ->count();

        $attendanceLate = Attendance::where('status', 'Late')
            ->whereMonth('attendance_date', now()->month)
            ->whereYear('attendance_date', now()->year)
            ->count();

        // ── Monthly fee collection (current year, area chart) ────
        $monthlyRevenueRaw = Fee::selectRaw('MONTH(payment_date) as month, SUM(paid_amount) as total')
            ->whereYear('payment_date', now()->year)
            ->whereNotNull('payment_date')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $monthlyRevenue = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyRevenue[] = round($monthlyRevenueRaw[$m] ?? 0, 2);
        }

        // ── Recent students (with relationships) ─────────────────
        $recentStudents = Student::with(['user', 'course'])
            ->latest()
            ->take(5)
            ->get();

        // ── Recent payments (real data) ───────────────────────────
        $recentPayments = Fee::with(['student.user'])
            ->whereNotNull('payment_date')
            ->latest('payment_date')
            ->take(5)
            ->get();

        // ── Extra stats for cards ─────────────────────────────────
        $placements    = Placement::where('placement_status', 1)->count();
        $totalDue      = Fee::sum('due_amount');

        return view('admin.dashboard', compact(
            'students', 'trainers', 'courses', 'revenue',
            'monthlyEnrollments',
            'attendancePresent', 'attendanceAbsent', 'attendanceLate',
            'monthlyRevenue',
            'recentStudents', 'recentPayments',
            'placements', 'totalDue'
        ));
    }
}
