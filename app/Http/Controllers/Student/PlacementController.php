<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PlacementController extends Controller
{
    public function index()
    {
        $student    = Auth::user()->student;
        $placements = $student->placements()->orderByDesc('placement_date')->get();
        $placed     = $placements->where('placement_status', true)->first();

        return view('student.placement.index', compact('placements', 'placed'));
    }
}
