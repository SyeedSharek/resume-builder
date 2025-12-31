<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->paginate(20);

        // Mark all as read when viewing
        Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return view('frontend.customer.notifications.index', compact('notifications'));
    }

    public function getUnreadCount()
    {
        $count = Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->count();

        return response()->json(['count' => $count]);
    }

    public function getRecent()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return response()->json($notifications);
    }

    public function markAsRead($id)
    {
        $notification = Notification::where('user_id', Auth::id())
            ->findOrFail($id);

        $notification->update([
            'is_read' => true,
            'read_at' => now()
        ]);

        return response()->json(['success' => true]);
    }

    public function markAllAsRead()
    {
        Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);

        return response()->json(['success' => true]);
    }

    public function delete($id)
    {
        $notification = Notification::where('user_id', Auth::id())
            ->findOrFail($id);

        $notification->delete();

        return response()->json(['success' => true]);
    }

    public function deleteAll()
    {
        Notification::where('user_id', Auth::id())->delete();

        return response()->json(['success' => true]);
    }

    public function updatePreferences(Request $request)
    {
        $request->validate([
            'email_notifications' => 'boolean',
            'push_notifications' => 'boolean',
            'job_alerts' => 'boolean',
            'course_updates' => 'boolean',
            'resume_feedback' => 'boolean',
            'marketing_emails' => 'boolean'
        ]);

        $user = Auth::user();
        $preferences = $user->notificationPreferences ?? [];

        $preferences = array_merge($preferences, $request->only([
            'email_notifications',
            'push_notifications', 
            'job_alerts',
            'course_updates',
            'resume_feedback',
            'marketing_emails'
        ]));

        $user->update(['notification_preferences' => $preferences]);

        return response()->json([
            'success' => true,
            'message' => 'Notification preferences updated successfully!'
        ]);
    }

    public function getPreferences()
    {
        $user = Auth::user();
        $preferences = $user->notification_preferences ?? [
            'email_notifications' => true,
            'push_notifications' => true,
            'job_alerts' => true,
            'course_updates' => true,
            'resume_feedback' => true,
            'marketing_emails' => false
        ];

        return response()->json($preferences);
    }

    // Helper method to create notifications
    public static function create($userId, $type, $title, $message, $data = null, $actionUrl = null)
    {
        return Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data ? json_encode($data) : null,
            'action_url' => $actionUrl,
            'is_read' => false
        ]);
    }

    // Notification types and their handlers
    public static function jobApplicationUpdate($userId, $jobTitle, $status, $jobId)
    {
        $statusMessages = [
            'interviewed' => 'Your application has been shortlisted for an interview!',
            'rejected' => 'Unfortunately, your application was not selected.',
            'offered' => 'Congratulations! You have received a job offer.',
            'hired' => 'Congratulations! You have been hired.'
        ];

        $message = $statusMessages[$status] ?? 'Your job application status has been updated.';

        return self::create(
            $userId,
            'job_application',
            "Job Application Update - {$jobTitle}",
            $message,
            ['job_id' => $jobId, 'status' => $status],
            route('customer.jobs.show', $jobId)
        );
    }

    public static function courseEnrollment($userId, $courseTitle, $courseId)
    {
        return self::create(
            $userId,
            'course_enrollment',
            'Course Enrollment Successful',
            "You have successfully enrolled in {$courseTitle}. Start learning now!",
            ['course_id' => $courseId],
            route('customer.learning.study', $courseId)
        );
    }

    public static function certificateEarned($userId, $courseTitle, $certificateId)
    {
        return self::create(
            $userId,
            'certificate',
            'Certificate Earned!',
            "Congratulations! You have earned a certificate for completing {$courseTitle}.",
            ['certificate_id' => $certificateId],
            route('customer.learning.certificates')
        );
    }

    public static function resumeViewed($userId, $resumeTitle, $viewCount)
    {
        return self::create(
            $userId,
            'resume_activity',
            'Resume Viewed',
            "Your resume '{$resumeTitle}' has been viewed {$viewCount} times this week.",
            ['view_count' => $viewCount],
            route('customer.analytics.resume')
        );
    }

    public static function aiSuggestion($userId, $type, $resumeId = null)
    {
        $messages = [
            'summary' => 'AI has generated a new professional summary for your resume.',
            'experience' => 'AI has optimized your work experience descriptions.',
            'skills' => 'AI has recommended new skills to add to your profile.',
            'ats_scan' => 'Your resume ATS scan results are ready.'
        ];

        $message = $messages[$type] ?? 'AI has new suggestions for your profile.';

        return self::create(
            $userId,
            'ai_suggestion',
            'AI Suggestion Available',
            $message,
            ['type' => $type, 'resume_id' => $resumeId],
            $resumeId ? route('customer.resume.edit', $resumeId) : route('customer.dashboard')
        );
    }

    public static function subscriptionExpiring($userId, $planName, $expiryDate)
    {
        return self::create(
            $userId,
            'subscription',
            'Subscription Expiring Soon',
            "Your {$planName} subscription will expire on {$expiryDate}. Renew now to continue enjoying premium features.",
            ['expiry_date' => $expiryDate],
            route('customer.subscriptions.current')
        );
    }

    public static function newJobMatch($userId, $jobTitle, $matchScore, $jobId)
    {
        return self::create(
            $userId,
            'job_match',
            'New Job Match Found!',
            "We found a {$matchScore}% match for you: {$jobTitle}. Apply now!",
            ['job_id' => $jobId, 'match_score' => $matchScore],
            route('customer.jobs.show', $jobId)
        );
    }
}