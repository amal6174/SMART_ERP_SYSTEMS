<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_id'     => 'required|exists:students,id',
            'total_fee'      => 'required|numeric|min:0',
            'paid_amount'    => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,bank,upi,cheque',
            'payment_date'   => 'required|date',
            'remarks'        => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.required'     => 'Please select a student.',
            'student_id.exists'       => 'Selected student does not exist.',
            'total_fee.required'      => 'Total fee is required.',
            'total_fee.numeric'       => 'Total fee must be a number.',
            'paid_amount.required'    => 'Paid amount is required.',
            'paid_amount.numeric'     => 'Paid amount must be a number.',
            'payment_method.required' => 'Payment method is required.',
            'payment_method.in'       => 'Invalid payment method selected.',
            'payment_date.required'   => 'Payment date is required.',
            'payment_date.date'       => 'Invalid payment date.',
        ];
    }
}
