<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentBatchRequest extends FormRequest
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

        $batch = $this->route('student_batches');

        return [

            'course_id' => 'required|exists:courses,id',

            'trainer_id' => 'required|exists:trainers,id',

            'batch_name' => 'required|max:255',

           
            
            
            'start_date' => 'required|date',

            'end_date' => 'nullable|date|after_or_equal:start_date',

            'timing' => 'required|max:100',

            'capacity' => 'required|integer|min:1',

            'status' => 'required|boolean',

        ];
    }
}
