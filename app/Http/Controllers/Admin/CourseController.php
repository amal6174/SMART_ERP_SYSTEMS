<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CourseController extends Controller
{
   
    public function index(Request $request)
    {
        $search = $request->search;
        $courses = Course::withCount('students')

         ->when($search, function ($query) use ($search) {

          $query->where('course_name', 'like', "%{$search}%")
          ->orWhere('duration', 'like', "%{$search}%");
            
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        return view('admin.courses.index', compact('courses','search'));
            
            
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.courses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CourseRequest $request)
    {
        Course::create([
            'course_name' => $request->course_name,
            'duration' => $request->duration,
            'fees' => $request->fees,
            'description' => $request->description,
            
        ]);

        return redirect()->route('courses.index')->with('success', 'Course created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
         $course->load('students.user');
        return view('admin.courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
   
        return view('admin.courses.edit', compact('course'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CourseRequest $request, Course $course)
    {
        DB::transaction(function () use ($request, $course) {
            $course->update([
                'course_name' => $request->course_name,
                'duration' => $request->duration,
                'fees' => $request->fees,
                'description' => $request->description,
            ]);
        });
      

        return redirect()->route('courses.index')->with('success', 'Course updated successfully.');
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        if($course->students()->count() > 0){
           
        return redirect()->route('courses.index')->with('error', 'Cannot delete course with enrolled students.');
        }

        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted successfully.'); 
        
    }
}
