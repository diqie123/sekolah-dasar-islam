<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRegistrationRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'student_full_name' => ['required', 'string', 'max:150'],
            'student_nick_name' => ['nullable', 'string', 'max:80'],
            'birth_place' => ['required', 'string', 'max:120'],
            'birth_date' => ['required', 'date'],
            'gender' => ['required', 'string', 'in:laki-laki,perempuan'],
            'address' => ['required', 'string', 'max:5000'],
            'parent_name' => ['required', 'string', 'max:150'],
            'parent_email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:30'],
            'target_grade' => ['required', 'string', 'max:20'],
            'message' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
