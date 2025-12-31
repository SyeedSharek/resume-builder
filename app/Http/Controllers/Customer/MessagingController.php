<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessagingController extends Controller
{
    public function index()
    {
        $conversations = Conversation::where('user_one_id', Auth::id())
            ->orWhere('user_two_id', Auth::id())
            ->with(['userOne', 'userTwo', 'messages' => function($query) {
                $query->latest()->limit(1);
            }])
            ->orderByDesc('updated_at')
            ->paginate(10);

        return view('frontend.customer.messaging.index', compact('conversations'));
    }

    public function show($id)
    {
        $conversation = Conversation::where(function($query) {
                $query->where('user_one_id', Auth::id())
                      ->orWhere('user_two_id', Auth::id());
            })
            ->with(['userOne', 'userTwo', 'messages.sender'])
            ->findOrFail($id);

        // Mark messages as read
        Message::where('conversation_id', $id)
            ->where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        $messages = $conversation->messages()->with('sender')->orderBy('created_at')->get();

        return view('frontend.customer.messaging.conversation', compact('conversation', 'messages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string|max:1000'
        ]);

        $receiverId = $request->receiver_id;
        $senderId = Auth::id();

        // Find or create conversation
        $conversation = Conversation::where(function($query) use ($senderId, $receiverId) {
                $query->where('user_one_id', $senderId)->where('user_two_id', $receiverId);
            })
            ->orWhere(function($query) use ($senderId, $receiverId) {
                $query->where('user_one_id', $receiverId)->where('user_two_id', $senderId);
            })
            ->first();

        if (!$conversation) {
            $conversation = Conversation::create([
                'user_one_id' => $senderId,
                'user_two_id' => $receiverId
            ]);
        }

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $senderId,
            'receiver_id' => $receiverId,
            'message' => $request->message,
            'is_read' => false
        ]);

        $conversation->touch();

        return response()->json([
            'success' => true,
            'message' => $message->load('sender'),
            'conversation_id' => $conversation->id
        ]);
    }

    public function sendMessage(Request $request, $conversationId)
    {
        $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        $conversation = Conversation::where(function($query) {
                $query->where('user_one_id', Auth::id())
                      ->orWhere('user_two_id', Auth::id());
            })
            ->findOrFail($conversationId);

        $receiverId = ($conversation->user_one_id == Auth::id()) 
            ? $conversation->user_two_id 
            : $conversation->user_one_id;

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => Auth::id(),
            'receiver_id' => $receiverId,
            'message' => $request->message,
            'is_read' => false
        ]);

        $conversation->touch();

        return response()->json([
            'success' => true,
            'message' => $message->load('sender')
        ]);
    }

    public function startConversation(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'message' => 'required|string|max:1000'
        ]);

        $receiverId = $request->user_id;
        $senderId = Auth::id();

        if ($receiverId == $senderId) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot start a conversation with yourself.'
            ], 400);
        }

        // Check if conversation already exists
        $conversation = Conversation::where(function($query) use ($senderId, $receiverId) {
                $query->where('user_one_id', $senderId)->where('user_two_id', $receiverId);
            })
            ->orWhere(function($query) use ($senderId, $receiverId) {
                $query->where('user_one_id', $receiverId)->where('user_two_id', $senderId);
            })
            ->first();

        if (!$conversation) {
            $conversation = Conversation::create([
                'user_one_id' => $senderId,
                'user_two_id' => $receiverId
            ]);
        }

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $senderId,
            'receiver_id' => $receiverId,
            'message' => $request->message,
            'is_read' => false
        ]);

        return response()->json([
            'success' => true,
            'conversation_id' => $conversation->id,
            'message' => 'Conversation started successfully!'
        ]);
    }

    public function markAsRead($conversationId)
    {
        Message::where('conversation_id', $conversationId)
            ->where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return response()->json(['success' => true]);
    }

    public function deleteConversation($id)
    {
        $conversation = Conversation::where(function($query) {
                $query->where('user_one_id', Auth::id())
                      ->orWhere('user_two_id', Auth::id());
            })
            ->findOrFail($id);

        $conversation->messages()->delete();
        $conversation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Conversation deleted successfully!'
        ]);
    }

    public function searchUsers(Request $request)
    {
        $query = $request->get('q');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $users = User::where('id', '!=', Auth::id())
            ->where(function($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%')
                  ->orWhere('email', 'like', '%' . $query . '%');
            })
            ->whereIn('role', ['instructor', 'vendor']) // Only allow messaging with instructors and vendors
            ->select('id', 'name', 'email', 'avatar')
            ->limit(10)
            ->get();

        return response()->json($users);
    }

    public function getUnreadCount()
    {
        $count = Message::where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->count();

        return response()->json(['count' => $count]);
    }

    public function getRecentMessages()
    {
        $conversations = Conversation::where('user_one_id', Auth::id())
            ->orWhere('user_two_id', Auth::id())
            ->with(['userOne', 'userTwo', 'messages' => function($query) {
                $query->latest()->limit(1);
            }])
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get();

        return response()->json($conversations);
    }
}