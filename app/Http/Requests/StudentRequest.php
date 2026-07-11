<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

     $student = $this->route('student');

        // return [
        //     'name'          => 'required|string|max:255',
        //     'email'         => 'required|email|unique:users,email',
        //     'phone'         => 'nullable|max:15',
        //     'password'      => 'required|min:8',

        //     'course_id'     => 'required|exists:courses,id',
        //     'roll_no'       => 'required|unique:students,roll_no',

        //     'address'       => 'nullable',
        //     'dob'           => 'required|date',
        //     'joining_date'  => 'required|date',

        //     'status'        => 'required'
        // ];

 $student = $this->route('student');

    return [

        'name' => 'required|string|max:255',

        'email' => [
            'required',
            'email',
            Rule::unique('users','email')
                ->ignore(optional($student)->user_id),
        ],

        'phone' => 'required|max:15',

        'password' => $this->isMethod('post')
            ? 'required|min:8'
            : 'nullable|min:8',

        'course_id' => 'required|exists:courses,id',

        'roll_no' => [
            'required',
            Rule::unique('students','roll_no')
                ->ignore(optional($student)->id),
        ],

        'address' => 'nullable',

        'dob' => 'required|date',

        'joining_date' => 'required|date',

        'status' => 'required'

    ];
    }
}
