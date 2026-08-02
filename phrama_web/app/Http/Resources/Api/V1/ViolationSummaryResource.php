<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ViolationSummaryResource extends JsonResource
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
            'violation_number' => $this->violation_number,
            'pharmacy' => $this->pharmacy ? [
                'id' => $this->pharmacy->id,
                'name' => $this->pharmacy->name,
            ] : null,
            'type' => $this->type ? [
                'id' => $this->type->id,
                'name' => $this->type->name,
            ] : null,
            'user' => $this->user ? [
                'id' => $this->user->id,
                'name' => $this->user->name,
            ] : null,
            'severity' => $this->severity,
            'severity_label' => $this->severity_label,
            'status' => $this->status,
            'status_label' => $this->status_label,
            'description' => $this->description,
            'action_taken' => $this->action_taken,
            'created_at' => optional($this->created_at)->toISOString(),
            'closed_at' => optional($this->closed_at)->toISOString(),
        ];
    }
}
