<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'website' => $this->website,
            'logo' => $this->logo ? asset('storage/' . $this->logo) : null,
            'industry' => $this->industry,
            'size' => $this->size,
            'location' => $this->location,
            'verified' => $this->verified,
            'jobs_count' => $this->jobs_count ?? $this->jobs()->count(),
            'created_at' => $this->created_at->toISOString(),
        ];
    }
}