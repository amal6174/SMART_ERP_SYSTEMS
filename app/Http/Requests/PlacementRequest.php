<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PlacementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_id'       => 'required|exists:students,id',
            'company_name'     => 'required|string|max:255',
            'position'         => 'nullable|string|max:255',
            'location'         => 'nullable|string|max:255',
            'package'          => 'required|string|max:100',
            'placement_date'   => 'nullable|date',
            'placement_status' => 'required|in:0,1',
            'remarks'          => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.required'       => 'Please select a student.',
            'student_id.exists'         => 'Selected student does not exist.',
            'company_name.required'     => 'Company name is required.',
            'package.required'          => 'Package/CTC is required.',
            'placement_status.required' => 'Placement status is required.',
            'placement_status.in'       => 'Invalid placement status.',
        ];
    }
}
