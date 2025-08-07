<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JobResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'company_name' => $this->company_name,
            'location' => $this->location,
            'employment_type' => $this->employment_type,
            'salary_range' => $this->salary_range,
            'submission_deadline' => $this->submission_deadline->toDateString(),
            'sector' => $this->sector,
            'description' => $this->description,
            'created_at' => $this->created_at->toDateTimeString(),
            'business' => [
                'id' => $this->business->id,
                'name' => $this->business->name,
            ]
        ];
    }
}
