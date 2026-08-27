<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLeaveTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $leaveType = $this->route('leaveType');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('leave_types', 'name')
                    ->ignore($leaveType),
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