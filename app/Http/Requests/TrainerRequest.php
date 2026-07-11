<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Trainer;

class TrainerRequest extends FormRequest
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


        $trainer = $this->route('trainer');

        $emailRule = Rule::unique('users', 'email');

        if ($trainer) {
            $emailRule->ignore($trainer->user_id);
        }
        return [


            'name' => 'required|max:255',

            'email' => [
                'required',
                'email',
                $emailRule,
            ],
            'phone' => 'nullable|max:15',

          'password' => $this->isMethod('post')
            ? 'required|min:8'
            : 'nullable|min:8',

            'specialization' => 'required|max:255',



            'experience' => 'required|numeric|min:0',

            'address' => 'nullable',

            'status' => 'required',



        ];
    }
}
