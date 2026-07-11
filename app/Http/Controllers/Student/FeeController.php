<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class FeeController extends Controller
{
    public function index()
    {
        $student  = Auth::user()->student;
        $fees     = $student->fees()->orderByDesc('payment_date')->get();

        $totalFee   = $fees->max('total_fee') ?? 0;
        $paidAmount = $fees->sum('paid_amount');
        $dueAmount  = max(0, $totalFee - $paidAmount);
        $paidPct    = $totalFee > 0 ? min(100, round(($paidAmount / $totalFee) * 100)) : 0;

        // Payment method breakdown
        $byMethod = $fees->groupBy('payment_method')
            ->map(fn($g) => ['count' => $g->count(), 'total' => $g->sum('paid_amount')]);

        return view('student.fees.index', compact(
            'fees', 'totalFee', 'paidAmount', 'dueAmount', 'paidPct', 'byMethod'
        ));
    }
}
