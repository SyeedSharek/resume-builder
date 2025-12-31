<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema(
 *     schema="Resume",
 *     type="object",
 *     title="Resume",
 *     description="Resume model",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="title", type="string", example="Software Developer Resume"),
 *     @OA\Property(property="summary", type="string", example="Experienced software developer..."),
 *     @OA\Property(property="personal_info", type="object"),
 *     @OA\Property(property="status", type="string", example="active"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
class ResumeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'summary' => $this->summary,
            'personal_info' => $this->personal_info,
            'status' => $this->status,
            'template' => new ResumeTemplateResource($this->whenLoaded('template')),
            'experiences' => ExperienceResource::collection($this->whenLoaded('experiences')),
            'education' => EducationResource::collection($this->whenLoaded('education')),
            'skills' => SkillResource::collection($this->whenLoaded('skills')),
            'projects' => $this->projects,
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}