<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $employeeId = $this->route('employee')->id;

        return [
            'department_id' => [
                'required',
                'integer',
                'exists:departments,id',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('employees', 'email')
                    ->ignore($employeeId),
            ],

            'phone' => [
                'required',
                'string',
                'max:20',
            ],

            'joining_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'status' => [
                'required',
                'boolean',
            ],
        ];
    }
}