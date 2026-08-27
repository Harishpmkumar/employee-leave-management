<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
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
                'unique:employees,email',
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