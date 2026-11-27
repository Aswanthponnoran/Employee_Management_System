<?php

namespace App\Http\Requests;

use App\Models\Employee;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Validation for both creating (POST) and updating (PUT/PATCH) an employee. */
class EmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $employee = $this->route('employee'); // null when creating

        return [
            'name'          => ['required', 'string', 'min:2', 'max:100', "regex:/^[\pL\s.'-]+$/u"],
            'email'         => ['required', 'email', 'max:255', Rule::unique('employees', 'email')->ignore($employee)],
            'phone'         => ['required', 'string', 'regex:/^\+?[0-9\s-]{7,15}$/'],
            'date_of_birth' => ['required', 'date', 'before_or_equal:' . now()->subYears(18)->toDateString(), 'after:1900-01-01'],
            'gender'        => ['required', Rule::in(array_keys(Employee::GENDERS))],
            'address'       => ['required', 'string', 'max:500'],
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'photo'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo'  => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.regex'                    => 'The name may only contain letters, spaces, dots, apostrophes and hyphens.',
            'phone.regex'                   => 'Enter a valid phone number (7–15 digits, optional leading +).',
            'date_of_birth.before_or_equal' => 'The employee must be at least 18 years old.',
            'department_id.required'        => 'Please select a department.',
            'department_id.exists'          => 'The selected department does not exist.',
            'photo.max'                     => 'The profile photo must not be larger than 2 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'date_of_birth' => 'date of birth',
            'department_id' => 'department',
            'photo'         => 'profile photo',
        ];
    }
}
