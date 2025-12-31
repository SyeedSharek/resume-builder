<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = [
            [
                'id' => 1,
                'type' => 'application',
                'title' => 'New Application',
                'message' => 'Sarah Johnson applied for UI/UX Designer',
                'time' => '2 min ago',
                'read' => false,
                'icon' => 'bi-person-plus',
                'color' => 'success'
            ],
            [
                'id' => 2,
                'type' => 'interview',
                'title' => 'Interview Reminder',
                'message' => 'Interview with Mike Chen in 30 minutes',
                'time' => '30 min',
                'read' => false,
                'icon' => 'bi-calendar-event',
                'color' => 'warning'
            ],
            [
                'id' => 3,
                'type' => 'performance',
                'title' => 'Job Performance',
                'message' => 'Senior Developer job got 15 new views',
                'time' => '1 hour ago',
                'read' => true,
                'icon' => 'bi-star-fill',
                'color' => 'info'
            ]
        ];

        return response()->json($notifications);
    }

    public function markAsRead(Request $request)
    {
        $notificationId = $request->input('id');
        
        // Mock marking as read
        return response()->json(['success' => true, 'message' => 'Notification marked as read']);
    }

    public function markAllAsRead()
    {
        // Mock marking all as read
        return response()->json(['success' => true, 'message' => 'All notifications marked as read']);
    }
}