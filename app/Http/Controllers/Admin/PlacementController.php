<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PlacementRequest;
use App\Models\Placement;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;

class PlacementController extends Controller
{
    /**
     * All placement records with search.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $placements = Placement::with(['student.user', 'student.course'])
            ->when($search, function ($query) use ($search) {
                $query->where('company_name', 'LIKE', "%{$search}%")
                      ->orWhere('position', 'LIKE', "%{$search}%")
                      ->orWhereHas('student.user', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.placements.index', compact('placements', 'search'));
    }

    /**
     * Show the add placement form.
     */
    public function create()
    {
        $students = Student::with(['user', 'course'])->get();
        return view('admin.placements.create', compact('students'));
    }

    /**
     * Store a new placement record.
     */
    public function store(PlacementRequest $request)
    {
        Placement::create($request->validated());

        return redirect()
            ->route('placements.index')
            ->with('success', 'Placement record added successfully.');
    }

    /**
     * Show the edit form.
     */
    public function edit(Placement $placement)
    {
        $students = Student::with(['user', 'course'])->get();
        return view('admin.placements.edit', compact('placement', 'students'));
    }

    /**
     * Update an existing placement record.
     */
    public function update(PlacementRequest $request, Placement $placement)
    {
        $placement->update($request->validated());

        return redirect()
            ->route('placements.index')
            ->with('success', 'Placement record updated successfully.');
    }

    /**
     * Delete a placement record.
     */
    public function destroy(Placement $placement)
    {
        $placement->delete();

        return redirect()
            ->route('placements.index')
            ->with('success', 'Placement record deleted successfully.');
    }

    /**
     * Placement report — summary by course with placed/unplaced counts.
     */
    public function report()
    {
        // Summary stats
        $totalPlaced   = Placement::where('placement_status', 1)->count();
        $totalUnplaced = Placement::where('placement_status', 0)->count();
        $totalRecords  = Placement::count();

        // Group by course
        $courses = Course::withCount(['students as total_students'])
            ->with(['students.placements'])
            ->get()
            ->map(function ($course) {
                $placed   = $course->students->filter(fn($s) => $s->placements->where('placement_status', 1)->count() > 0)->count();
                $unplaced = $course->total_students - $placed;
                $course->placed_count   = $placed;
                $course->unplaced_count = max(0, $unplaced);
                return $course;
            });

        // Top companies
        $topCompanies = Placement::where('placement_status', 1)
            ->selectRaw('company_name, COUNT(*) as count')
            ->groupBy('company_name')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        // Recent placements
        $recentPlacements = Placement::with(['student.user', 'student.course'])
            ->where('placement_status', 1)
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.placements.report', compact(
            'totalPlaced',
            'totalUnplaced',
            'totalRecords',
            'courses',
            'topCompanies',
            'recentPlacements'
        ));
    }
}
