<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $studentId = $this->route('student')?->id ?? $this->route('student');

        return [
            'full_name' => ['required', 'string', 'max:150'],
            'nis' => ['nullable', 'string', 'max:40', Rule::unique('students', 'nis')->ignore($studentId)],
            'gender' => ['nullable', 'string', Rule::in(['Laki-laki', 'Perempuan'])],
            'birth_date' => ['nullable', 'date'],
            'grade' => ['nullable', 'string', 'max:20'],
            'is_active' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'max:4096'],
            'parent_name' => ['nullable', 'string', 'max:150'],
            'parent_phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:4000'],
        ];
    }
}
