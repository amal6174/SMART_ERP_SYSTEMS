<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StudentBatch;
use App\Models\Course;
use App\Models\Trainer;
use App\Models\Student;
use  App\Http\Requests\StudentBatchRequest;

class StudentBatchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $batches = StudentBatch::with([
            'course',
            'trainer.user'
        ])
            ->withCount('students')

            ->when($search, function ($query) use ($search) {

                $query->where('batch_name', 'LIKE', "%{$search}%")
                    ->orWhere('batch_code', 'LIKE', "%{$search}%")
                    ->orWhereHas('course', function ($q) use ($search) {

                        $q->where('course_name', 'LIKE', "%{$search}%");
                    });
            })

            ->latest()

            ->paginate(10)

            ->withQueryString();

        return view(
            'admin.batches.index',
            compact('batches', 'search')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses = Course::orderBy('course_name')->get();

        $trainers = Trainer::with('user')->get();

        return view(
            'admin.batches.create',
            compact(
                'courses',
                'trainers'
            )
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        StudentBatch::create([

            'course_id'  => $request->course_id,

            'trainer_id' => $request->trainer_id,

            'batch_name' => $request->batch_name,

            'batch_code' => $request->batch_code,

            'start_date' => $request->start_date,

            'end_date'   => $request->end_date,

            'timing'     => $request->timing,

            'capacity'   => $request->capacity,

            'status'     => $request->status,

        ]);

        return redirect()
            ->route('student-batches.index')
            ->with('success', 'Batch created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(StudentBatch $student_batch)
    {

    //  dd($student_batch->toArray());
        $student_batch->load([
            'course',
            'trainer.user',
            'students.user'
        ]);

    //         dd(
    //     $batch->course_id,
    //     $batch->course
    // );

   return view('admin.batches.show', [
        'batch' => $student_batch
    ]);
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StudentBatch $student_batch)
    {

  
        $courses = Course::orderBy('course_name')->get();

        $trainers = Trainer::with('user')->get();

       return view(
        'admin.batches.edit',
        [
            'batch' => $student_batch,
            'courses' => $courses,
            'trainers' => $trainers,
        ]
    );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StudentBatchRequest $request, StudentBatch $student_batch)
    {
    //   dd($student_batch);
        $student_batch->update([

            'course_id'  => $request->course_id,

            'trainer_id' => $request->trainer_id,

            'batch_name' => $request->batch_name,

            'batch_code' => $request->batch_code,

            'start_date' => $request->start_date,

            'end_date'   => $request->end_date,

            'timing'     => $request->timing,

            'capacity'   => $request->capacity,

            'status'     => $request->status,

        ]);

        return redirect()
            ->route('student-batches.index')
            ->with('success', 'Batch updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StudentBatch $student_batch)
    {
        if( $student_batch->students()->count() > 0) {
            return redirect()
                ->route('student-batches.index')
                ->with('error', 'Student batch cannot be deleted because it has associated students.');
                
        }

        $student_batch->delete();

        return redirect()
            ->route('student-batches.index')
            ->with('success', 'Batch deleted successfully.');
    }

  public function assignStudents(StudentBatch $batch)
   {

//    dd(
//         $batch->course_id,
//         Student::count(),
//         Student::where('course_id', $batch->course_id)->count(),
//         Student::whereNull('batch_id')->count(),
//         Student::where('course_id', $batch->course_id)
//                ->whereNull('batch_id')
//                ->count()
//     );

    $students = Student::with('user')
        ->where('course_id', $batch->course_id)
        ->where(function ($q) use ($batch) {

            $q->whereNull('batch_id')
              ->orWhere('batch_id', $batch->id);

        })
        ->orderBy('roll_no')
        ->get();

    return view(
        'admin.batches.assign',
        compact('batch', 'students')
    );




    // $students=Student::whereNull('batch_id')

    //             ->where('course_id',$batch->course_id)

    //             ->with('user')

    //             ->get();

    // return view(
    //     'admin.batches.assign',
    //     compact(
    //         'batch',
    //         'students'
    //     )
    // );

   }


   public function storeAssignedStudents(Request $request,StudentBatch $batch)
{

    Student::whereIn(
        'id',
        $request->students
    )

    ->update([

        'batch_id'=>$batch->id

    ]);

    return redirect()

            ->route('student-batches.show',$batch)

            ->with(

                'success',

                'Students Assigned Successfully'

            );

}


}
