<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StudentRequest;
use App\Models\User;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
class StudentController extends Controller
{
    
    
    public function index(Request $request)
    {

        $search = $request->search;

    $students = Student::with(['user','course'])

        ->when($search,function($query) use($search){

            $query->where('roll_no','LIKE',"%{$search}%")
                  ->orWhereHas('user',function($q) use($search){

                    $q->where('name','LIKE',"%{$search}%")
                      ->orWhere('email','LIKE',"%{$search}%");

                  });

        })

        ->latest()

        ->paginate(10)

        ->withQueryString();

    return view('admin.students.index',compact(
        'students',
        'search'
    ));

    
    }


   
    public function create()
    {
        $courses = Course::all();
           return view('admin.students.create',compact('courses'));
    }

   
    public function store(StudentRequest $request)
    {
        DB::transaction(function () use ($request){

            $user  = User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'phone'     => $request->phone,
            'password'  => Hash::make($request->password),
            'role'      => 'student',
            'status'    => $request->status

            ]);


            Student::create([

            'user_id'       => $user->id,

            'course_id'     => $request->course_id,

            'roll_no'       => $request->roll_no,

            'address'       => $request->address,

            'dob'           => $request->dob,

            'joining_date'  => $request->joining_date

           ]);
        });

        return redirect()
            ->route('students.index')
            ->with('success','Student Added Successfully');

       


    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        $student->load('user','course');
        return view('admin.students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        $courses = Course::all();

        

        $student->load('user');

        return view('admin.students.edit', compact(
            'student',
            'courses'

        ));
       
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StudentRequest $request, Student $student)
    {
        DB::transaction(function() use ($request, $student){


          // User data
        $userData = [
            'name'   => $request->name,
            'email'  => $request->email,
            'phone'  => $request->phone,
            'status' => $request->status,
        ];

       // Password tabhi update hoga jab naya password diya ho
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $student->user->update($userData);



        // student Data

        // $student->user->update([

        //     'name' => $request->name,

        //     'email' => $request->email,

        //     'phone' => $request->phone,

        //     'status' => $request->status,

        // ]);

       // Student data
        $student->update([
            'course_id'    => $request->course_id,
            'roll_no'      => $request->roll_no,
            'address'      => $request->address,
            'dob'          => $request->dob,
            'joining_date' => $request->joining_date,
        ]);

        });

      return  redirect()
            ->route('students.index')
            ->with('success','Student Added Successfully');

        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        DB::transaction(function() use ($student){
            $student->user()->delete();
            $student->delete();

        });

        return redirect()->route('students.index')
                         ->with('success','Student Deleted Successfully');
    }
}
