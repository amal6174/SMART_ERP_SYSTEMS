<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class CourseRequest extends FormRequest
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
          $course = $this->route('course');
        return [
             'course_name' => [

            'required',

            'max:255',

            Rule::unique('courses','course_name')
                ->ignore(optional($course)->id),

        ],

            'duration' => 'required|max:100',

            'fees' => 'required|numeric|min:0',
            'description' => 'nullable',

           

        ];
    }
}
