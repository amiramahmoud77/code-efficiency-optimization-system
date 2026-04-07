<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use App\Http\Resources\MessageResource;

class MessageController extends Controller
{
    /**
     * Get all messages in a conversation
     */
    public function index(Conversation $conversation)
    {
        if ($conversation->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $messages = $conversation->messages()
            ->orderBy('created_at')
            ->get();

        return MessageResource::collection($messages);
    }

    /**
     * Send a new message (user or assistant)
     */
    public function store(Request $request, Conversation $conversation)
    {
        if ($conversation->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'content' => 'required|string',
            'role'    => 'required|in:user,assistant',
        ]);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'role'            => $request->role,
            'content'         => $request->content,
        ]);

        return new MessageResource($message);
    }
}