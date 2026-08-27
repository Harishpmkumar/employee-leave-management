<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LeaveRequestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'employee' => [
                'id' => $this->employee->id,
                'name' => $this->employee->name,
                'email' => $this->employee->email,
            ],

            'leave_type' => [
                'id' => $this->leaveType->id,
                'name' => $this->leaveType->name,
                'days_allowed' => $this->leaveType->days_allowed,
            ],

            'from_date' => $this->from_date->format('Y-m-d'),

            'to_date' => $this->to_date->format('Y-m-d'),

            'leave_days' => $this->leave_days,

            'reason' => $this->reason,

            'status' => $this->status,

            'approved_by' => $this->approver?->name,

            'approved_at' => $this->approved_at?->format('Y-m-d H:i:s'),

            'created_at' => $this->created_at->format('Y-m-d H:i:s'),

            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}