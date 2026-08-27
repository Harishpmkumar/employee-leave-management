<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLeaveTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:leave_types,name',
            ],

            'days_allowed' => [
                'required',
                'integer',
                'min:1',
                'max:365',
            ],

            'status' => [
                'required',
                'boolean',
            ],
        ];
    }
}