<?php

namespace Database\Seeders;

use App\Models\DiscussionForum;
use App\Models\CourseEnrollment;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Database\Seeder;

class DiscussionForumSeeder extends Seeder
{
    public function run(): void
    {
        // Get course enrollments
        $enrollments = CourseEnrollment::with(['course', 'user'])->get();
        
        $questions = [
            'How do I complete this assignment?',
            'Can you explain this concept better?',
            'I\'m having trouble with the video quality',
            'When is the next assignment due?',
            'Can we get additional resources?',
            'Is there a study group for this course?',
            'How do I download the course materials?',
            'Can you provide more examples?',
            'What are the prerequisites for this lesson?',
            'How is the final grade calculated?'
        ];

        $contents = [
            'I\'m struggling to understand the requirements for this assignment. Could you provide more clarification?',
            'The concept explained in the video is quite complex. Can you break it down into simpler terms?',
            'The video seems to be buffering a lot and the audio is not clear. Is there an alternative way to access this content?',
            'I want to make sure I don\'t miss the deadline. When exactly is the next assignment due?',
            'Are there any additional reading materials or resources that could help me understand this topic better?',
            'I think it would be helpful to form a study group. Are other students interested in this?',
            'I can\'t seem to find the download link for the course materials. Where can I access them?',
            'The examples provided are helpful, but I could use a few more to fully grasp the concept.',
            'What background knowledge should I have before starting this lesson? Are there any prerequisites?',
            'I want to understand how my performance will be evaluated. Can you explain the grading criteria?'
        ];

        foreach ($enrollments->take(30) as $enrollment) {
            // Create main discussion
            $questionIndex = array_rand($questions);
            $discussion = DiscussionForum::create([
                'course_id' => $enrollment->course_id,
                'lesson_id' => Lesson::where('course_id', $enrollment->course_id)->inRandomOrder()->first()?->id,
                'user_id' => $enrollment->user_id,
                'title' => $questions[$questionIndex],
                'content' => $contents[$questionIndex],
                'is_pinned' => rand(0, 10) === 0, // 10% chance of being pinned
                'is_resolved' => rand(0, 3) === 0, // 25% chance of being resolved
                'views' => rand(5, 50),
                'created_at' => now()->subDays(rand(1, 30)),
                'updated_at' => now()->subDays(rand(0, 15))
            ]);

            // Add some replies (instructor and other students)
            $replyCount = rand(0, 3);
            for ($i = 0; $i < $replyCount; $i++) {
                $isInstructorReply = rand(0, 1) === 1;
                $replyUser = $isInstructorReply 
                    ? $enrollment->course->instructor_id 
                    : CourseEnrollment::where('course_id', $enrollment->course_id)
                        ->where('user_id', '!=', $enrollment->user_id)
                        ->inRandomOrder()
                        ->first()?->user_id ?? $enrollment->user_id;

                $replyContents = [
                    'Thanks for the question! Let me clarify this for you.',
                    'I had the same issue. Here\'s what worked for me.',
                    'You can find the answer in the course materials section.',
                    'I\'ll create additional resources to help with this topic.',
                    'Great question! This is a common point of confusion.',
                    'Let me schedule a live session to discuss this further.',
                    'Check the FAQ section, this might be covered there.',
                    'I\'ll update the lesson to make this clearer.'
                ];

                DiscussionForum::create([
                    'course_id' => $enrollment->course_id,
                    'lesson_id' => $discussion->lesson_id,
                    'user_id' => $replyUser,
                    'title' => 'Reply',
                    'content' => $replyContents[array_rand($replyContents)],
                    'parent_id' => $discussion->id,
                    'created_at' => $discussion->created_at->addMinutes(rand(30, 1440)),
                    'updated_at' => now()->subDays(rand(0, 10))
                ]);
            }
        }
    }
}