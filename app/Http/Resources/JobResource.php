<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema(
 *     schema="Job",
 *     type="object",
 *     title="Job",
 *     description="Job model",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="title", type="string", example="Senior Software Developer"),
 *     @OA\Property(property="description", type="string", example="We are looking for a senior software developer..."),
 *     @OA\Property(property="requirements", type="string", example="5+ years experience in PHP..."),
 *     @OA\Property(property="job_type", type="string", example="full-time"),
 *     @OA\Property(property="experience_level", type="string", example="senior"),
 *     @OA\Property(property="location", type="string", example="New York, NY"),
 *     @OA\Property(property="remote", type="boolean", example=true),
 *     @OA\Property(property="salary_min", type="number", example=80000),
 *     @OA\Property(property="salary_max", type="number", example=120000),
 *     @OA\Property(property="salary_currency", type="string", example="USD"),
 *     @OA\Property(property="status", type="string", example="published"),
 *     @OA\Property(property="views_count", type="integer", example=150),
 *     @OA\Property(property="applications_count", type="integer", example=25),
 *     @OA\Property(property="expires_at", type="string", format="date-time"),
 *     @OA\Property(property="published_at", type="string", format="date-time"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
class JobResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'requirements' => $this->requirements,
            'job_type' => $this->job_type,
            'experience_level' => $this->experience_level,
            'location' => $this->location,
            'remote' => $this->remote,
            'salary_min' => $this->salary_min,
            'salary_max' => $this->salary_max,
            'salary_currency' => $this->salary_currency,
            'status' => $this->status,
            'views_count' => $this->views_count,
            'applications_count' => $this->applications_count ?? $this->applications()->count(),
            'expires_at' => $this->expires_at->toISOString(),
            'published_at' => $this->published_at?->toISOString(),
            'company' => new CompanyResource($this->whenLoaded('company')),
            'benefits' => $this->whenLoaded('benefits', fn() => $this->benefits->pluck('name')),
            'skills' => $this->whenLoaded('skills', fn() => $this->skills->pluck('name')),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}