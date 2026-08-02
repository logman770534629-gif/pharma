<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PharmacyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'address' => $this->address,
            'district' => $this->when(
                $this->district,
                fn () => [
                    'id' => $this->district->id,
                    'name' => $this->district->name,
                ]
            ),
            'owner' => [
                'name' => $this->owner_name,
                'phone' => $this->owner_phone,
                'qualification' => $this->owner_qualification,
                'practice_status' => $this->practice_status,
            ],
            'license' => [
                'status' => $this->license_status,
                'status_label' => $this->license_status_label,
                'number' => $this->license_number,
                'issue_date' => optional($this->issue_date)->format('Y-m-d'),
                'expiry_date' => optional($this->expiry_date)->format('Y-m-d'),
            ],
            'notes' => $this->notes,
            'violation_count' => $this->whenCounted('violations'),
            'employees' => EmployeeResource::collection($this->whenLoaded('employees')),
            'violations' => ViolationSummaryResource::collection($this->whenLoaded('violations')),
            'created_at' => optional($this->created_at)->toISOString(),
            'updated_at' => optional($this->updated_at)->toISOString(),
        ];
    }
}
