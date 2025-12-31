<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema(
 *     schema="Course",
 *     type="object",
 *     title="Course",
 *     description="Course model",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="title", type="string", example="Advanced PHP Development"),
 *     @OA\Property(property="description", type="string", example="Learn advanced PHP concepts and frameworks"),
 *     @OA\Property(property="short_description", type="string", example="Master PHP development"),
 *     @OA\Property(property="level", type="string", enum={"beginner", "intermediate", "advanced"}, example="intermediate"),
 *     @OA\Property(property="price", type="number", example=99.99),
 *     @OA\Property(property="duration_hours", type="integer", example=40),
 *     @OA\Property(property="status", type="string", enum={"draft", "published", "archived"}, example="published"),
 *     @OA\Property(property="thumbnail", type="string", example="https://example.com/course-thumbnail.jpg"),
 *     @OA\Property(property="rating", type="number", example=4.5),
 *     @OA\Property(property="reviews_count", type="integer", example=150),
 *     @OA\Property(property="enrollments_count", type="integer", example=500),
 *     @OA\Property(property="published_at", type="string", format="date-time"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
class CourseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'short_description' => $this->short_description,
            'level' => $this->level,
            'price' => $this->price,
            'duration_hours' => $this->duration_hours,
            'status' => $this->status,
            'thumbnail' => $this->thumbnail ? asset('storage/' . $this->thumbnail) : null,
            'preview_video' => $this->preview_video ? asset('storage/' . $this->preview_video) : null,
            'rating' => $this->rating,
            'reviews_count' => $this->reviews_count,
            'enrollments_count' => $this->enrollments_count ?? $this->enrollments()->count(),
            'published_at' => $this->published_at?->toISOString(),
            'instructor' => new UserResource($this->whenLoaded('instructor')),
            'category' => new CourseCategoryResource($this->whenLoaded('category')),
            'chapters' => ChapterResource::collection($this->whenLoaded('chapters')),
            'tags' => $this->tags,
            'requirements' => $this->requirements,
            'what_you_learn' => $this->what_you_learn,
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}