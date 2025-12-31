<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        $messages = [
            [
                'id' => 1,
                'sender' => 'Alex Thompson',
                'avatar' => 'assets/images/avatar/default-avatar.webp',
                'message' => 'Thanks for the interview opportunity...',
                'time' => '5 min ago',
                'unread' => 2,
                'online' => true
            ],
            [
                'id' => 2,
                'sender' => 'Maria Garcia',
                'avatar' => 'assets/images/avatar/default-avatar.webp',
                'message' => 'When can we schedule the next round?',
                'time' => '1 hour ago',
                'unread' => 1,
                'online' => false
            ]
        ];

        return response()->json($messages);
    }

    public function show($conversationId)
    {
        $conversation = [
            'id' => $conversationId,
            'participant' => 'Alex Thompson',
            'messages' => [
                [
                    'sender' => 'Alex Thompson',
                    'message' => 'Thank you for considering my application.',
                    'time' => '10:30 AM',
                    'type' => 'received'
                ],
                [
                    'sender' => 'You',
                    'message' => 'We were impressed with your portfolio.',
                    'time' => '10:35 AM',
                    'type' => 'sent'
                ]
            ]
        ];

        return response()->json($conversation);
    }

    public function send(Request $request)
    {
        $request->validate([
            'recipient_id' => 'required',
            'message' => 'required|string'
        ]);

        // Mock sending message
        return response()->json([
            'success' => true,
            'message' => 'Message sent successfully',
            'data' => [
                'sender' => 'You',
                'message' => $request->message,
                'time' => now()->format('g:i A'),
                'type' => 'sent'
            ]
        ]);
    }
}