<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema(
 *     schema="Application",
 *     type="object",
 *     title="Application",
 *     description="Job application model",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="status", type="string", enum={"pending", "shortlisted", "interviewed", "hired", "rejected", "withdrawn"}, example="pending"),
 *     @OA\Property(property="cover_letter", type="string", example="I am interested in this position..."),
 *     @OA\Property(property="expected_salary", type="number", example=75000),
 *     @OA\Property(property="available_from", type="string", format="date", example="2024-02-01"),
 *     @OA\Property(property="viewed_at", type="string", format="date-time", nullable=true),
 *     @OA\Property(property="shortlisted_at", type="string", format="date-time", nullable=true),
 *     @OA\Property(property="rejected_at", type="string", format="date-time", nullable=true),
 *     @OA\Property(property="hired_at", type="string", format="date-time", nullable=true),
 *     @OA\Property(property="rejection_reason", type="string", nullable=true),
 *     @OA\Property(property="offer_details", type="string", nullable=true),
 *     @OA\Property(property="salary_offered", type="number", nullable=true),
 *     @OA\Property(property="start_date", type="string", format="date", nullable=true),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
class ApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'cover_letter' => $this->cover_letter,
            'expected_salary' => $this->expected_salary,
            'available_from' => $this->available_from?->toDateString(),
            'viewed_at' => $this->viewed_at?->toISOString(),
            'shortlisted_at' => $this->shortlisted_at?->toISOString(),
            'rejected_at' => $this->rejected_at?->toISOString(),
            'hired_at' => $this->hired_at?->toISOString(),
            'rejection_reason' => $this->rejection_reason,
            'offer_details' => $this->offer_details,
            'salary_offered' => $this->salary_offered,
            'start_date' => $this->start_date?->toDateString(),
            'user' => new UserResource($this->whenLoaded('user')),
            'job' => new JobResource($this->whenLoaded('job')),
            'resume' => new ResumeResource($this->whenLoaded('resume')),
            'interviews' => InterviewResource::collection($this->whenLoaded('interviews')),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}