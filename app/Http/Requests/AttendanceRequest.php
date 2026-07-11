<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'batch_id' => 'required|exists:student_batches,id',
            'attendance_date' => 'required|date',
            'attendance' => 'required|array|min:1',
            'attendance.*' => 'required|in:Present,Absent,Late',
        ];
    }

    public function messages(): array
    {
        return [
            'attendance.required' => 'Please mark attendance for at least one student.',
            'attendance.*.in' => 'Attendance status must be Present, Absent, or Late.',
        ];
    }
}
